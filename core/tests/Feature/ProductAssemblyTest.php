<?php

namespace Tests\Feature;

use App\Enums\Production\ProductAssemblyStatus;
use App\Exceptions\Inventory\InsufficientStockException;
use App\Http\Controllers\backend\AssemblyCostSheetReportController;
use App\Http\Controllers\backend\ProductAssemblyController;
use App\Models\backend\Branch;
use App\Models\backend\FinishedProduct;
use App\Models\backend\FinishedProductCategory;
use App\Models\backend\FinishedProductFamily;
use App\Models\backend\Part;
use App\Models\backend\PartCategory;
use App\Models\backend\RawMaterial;
use App\Models\backend\RawMaterialCategory;
use App\Models\backend\Role;
use App\Models\backend\Unit;
use App\Models\backend\User;
use App\Models\backend\Warehouse;
use App\Models\Inventory\PartStockBalance;
use App\Models\Inventory\PartStockMovement;
use App\Models\Inventory\RawMaterialStockBalance;
use App\Models\Inventory\RawMaterialStockMovement;
use App\Models\Production\PartBom;
use App\Models\Production\ProductAssemblyBatch;
use App\Models\Production\ProductBom;
use App\Models\Production\ProductionExpenseCategory;
use App\Services\Production\AssemblyCostSheetService;
use App\Services\Production\PartProductionService;
use App\Services\Production\ProductAssemblyService;
use Database\Seeders\ProductionFoundationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class ProductAssemblyTest extends TestCase
{
    use RefreshDatabase;

    public function test_final_assembly_can_post_an_entry_without_a_separate_draft_step(): void
    {
        $setup = $this->setupAssembly('10', '8');
        $user = new User;
        $user->setRelation('role', new Role(['is_super' => true]));
        $header = $this->header($setup, '2', '2');
        unset($header['planned_quantity'], $header['qc_status'], $header['reject_quantity']);
        $request = Request::create('/', 'POST', $header + [
            'post' => 1,
            'consumptions' => $this->consumptions($setup, '2', '4'),
        ]);
        $request->setUserResolver(fn () => $user);
        $response = app(ProductAssemblyController::class)->store($request);
        $entry = ProductAssemblyBatch::query()->sole();
        $this->assertSame(ProductAssemblyStatus::Completed, $entry->status);
        $this->assertSame('2.000000', $entry->planned_quantity);
        $this->assertSame(route('production.product-assemblies.show', $entry), $response->getTargetUrl());
        $this->assertDatabaseCount('finished_product_stock_movements', 1);
    }

    public function test_completion_consumes_mixed_components_and_receives_finished_product(): void
    {
        $setup = $this->setupAssembly('10', '8');
        $family = FinishedProductFamily::create(['name' => 'Controller', 'name_key' => 'controller']);
        $setup['product']->update(['finished_product_family_id' => $family->id]);
        $otherVariant = $setup['product']->replicate(['product_code', 'barcode']);
        $otherVariant->fill(['product_code' => 'FG-002', 'name' => 'Controller White'])->save();

        $service = app(ProductAssemblyService::class);
        $batch = $service->createDraft(
            $this->header($setup, '2', '2'),
            $this->consumptions($setup, '2', '4'),
            [],
            null,
        );

        $completed = $service->complete($batch, null);

        $this->assertSame(ProductAssemblyStatus::Completed, $completed->status);
        $this->assertDatabaseHas('raw_material_stock_balances', [
            'raw_material_id' => $setup['raw_material']->id,
            'warehouse_id' => $setup['warehouse']->id,
            'quantity' => 8,
        ]);
        $this->assertDatabaseHas('part_stock_balances', [
            'part_id' => $setup['part']->id,
            'warehouse_id' => $setup['warehouse']->id,
            'quantity' => 4,
        ]);
        $this->assertDatabaseHas('finished_product_stock_balances', [
            'finished_product_id' => $setup['product']->id,
            'warehouse_id' => $setup['warehouse']->id,
            'quantity' => 2,
        ]);
        $this->assertDatabaseMissing('finished_product_stock_balances', [
            'finished_product_id' => $otherVariant->id,
            'warehouse_id' => $setup['warehouse']->id,
        ]);
        $this->assertDatabaseHas('raw_material_stock_movements', [
            'source_type' => 'product_assembly_batch',
            'movement_type' => 'ASSEMBLY_CONSUMPTION',
            'direction' => 'OUT',
        ]);
        $this->assertDatabaseHas('part_stock_movements', [
            'source_type' => 'product_assembly_batch',
            'movement_type' => 'ASSEMBLY_CONSUMPTION',
            'direction' => 'OUT',
        ]);
        $this->assertDatabaseHas('finished_product_stock_movements', [
            'source_type' => 'product_assembly_batch',
            'movement_type' => 'ASSEMBLY_OUTPUT',
            'direction' => 'IN',
        ]);
        $this->assertDatabaseMissing('journal_entries', [
            'source_type' => 'product_assembly_batch',
            'source_id' => $batch->id,
        ]);
    }

    public function test_assembly_freezes_inherited_costs_and_adds_its_own_unit_rate_cost_once(): void
    {
        $setup = $this->setupAssembly('10', '8');
        $this->seed(ProductionFoundationSeeder::class);
        $setup['product']->update(['retail_price' => '8', 'wholesale_price' => '6']);
        $labour = ProductionExpenseCategory::query()->where('code', 'DIRECT_LABOUR')->firstOrFail();
        $power = ProductionExpenseCategory::query()->where('code', 'PRODUCTION_POWER')->firstOrFail();
        $marketing = ProductionExpenseCategory::query()->create([
            'code' => 'MARKETING',
            'name' => 'Marketing',
            'is_active' => true,
            'cost_sheet_group' => 'NON_PRODUCTION_OVERHEAD',
        ]);
        $inventorySource = [
            'branch_id' => $setup['branch']->id,
            'warehouse_id' => $setup['warehouse']->id,
            'movement_at' => now(),
            'direction' => 'IN',
            'source_id' => 1,
        ];
        RawMaterialStockMovement::query()->create($inventorySource + [
            'raw_material_id' => $setup['raw_material']->id,
            'movement_type' => 'OPENING',
            'quantity' => '10',
            'unit_cost' => '2',
            'source_type' => 'test_opening',
            'posting_key' => 'test:assembly:opening-raw',
        ]);

        $partBom = PartBom::query()->create([
            'part_id' => $setup['part']->id,
            'version' => 'V1',
            'output_quantity' => '1',
            'status' => 'ACTIVE',
        ]);
        $rawLine = [
            'raw_material_id' => $setup['raw_material']->id,
            'unit_id' => $setup['unit']->id,
        ];
        $partBom->items()->create($rawLine + [
            'required_quantity' => '1',
            'base_quantity' => '1',
            'wastage_percent' => '0',
        ]);
        $partService = app(PartProductionService::class);
        $partBatch = $partService->createDraft([
            'part_bom_id' => $partBom->id,
            'input_warehouse_id' => $setup['warehouse']->id,
            'output_warehouse_id' => $setup['warehouse']->id,
            'production_date' => today()->toDateString(),
            'planned_quantity' => '3',
            'good_quantity' => '2',
            'reject_quantity' => '1',
            'qc_status' => 'PARTIAL',
        ], [$rawLine + ['quantity' => '3']], [
            [
                'production_expense_category_id' => $labour->id,
                'allocation_basis' => 'PER_UNIT',
                'unit_rate' => '1',
                'cost_quantity' => '3',
                'note' => 'Molding',
            ],
            [
                'production_expense_category_id' => $power->id,
                'allocation_basis' => 'PER_UNIT',
                'unit_rate' => '0.2',
                'cost_quantity' => '3',
            ],
            [
                'production_expense_category_id' => $marketing->id,
                'amount' => '2',
            ],
        ], null);
        $completedPart = $partService->complete($partBatch, null);
        $this->assertSame('9.6000', $partService->materialCostPreview($completedPart)['stock_cost']);
        $this->assertDatabaseHas('part_stock_movements', [
            'source_type' => 'part_production_batch',
            'source_id' => $partBatch->id,
            'direction' => 'IN',
            'unit_cost' => 4.8,
        ]);
        $service = app(ProductAssemblyService::class);
        $batch = $service->createDraft($this->header($setup, '2', '2'), $this->consumptions($setup, '2', '1'), [[
            'production_expense_category_id' => $labour->id,
            'allocation_basis' => 'PER_UNIT',
            'unit_rate' => '0.5',
            'cost_quantity' => '2',
            'amount' => '99',
            'note' => 'Fitting',
        ], [
            'production_expense_category_id' => $marketing->id,
            'amount' => '3',
        ]], null);

        $partLine = $batch->consumptions->firstWhere('part_id', $setup['part']->id);
        $preview = $service->costPreview($batch);
        $breakdown = $preview['lines'][$partLine->id]['inherited_cost_breakdown'];
        $this->assertSame($partBatch->batch_no, $breakdown['part_batch_no']);
        $this->assertSame(['3.0000', '1.5000', '0.3000', '1.0000'], array_column($breakdown['rows'], 'amount'));
        $this->assertSame('Molding', $breakdown['rows'][1]['note']);
        $this->assertSame('8.8000', $preview['component_cost']);
        $this->assertSame('4.0000', $preview['expense_cost']);
        $this->assertSame('1.0000', $preview['inherited_overhead']);

        $completed = $service->complete($batch, null);
        $labour->update(['name' => 'Renamed labour']);
        $setup['product']->update(['wholesale_price' => '20']);
        PartStockMovement::query()->create($inventorySource + [
            'part_id' => $setup['part']->id,
            'movement_type' => 'PURCHASE_RECEIPT',
            'quantity' => '1',
            'unit_cost' => '10',
            'source_type' => 'test_purchase_receipt',
            'posting_key' => 'test:assembly:later-part-in',
        ]);

        $frozen = $service->costPreview($completed->fresh());
        $this->assertSame($breakdown, $frozen['lines'][$partLine->id]['inherited_cost_breakdown']);
        $this->assertSame('Direct Labour', $completed->expenses()->where('production_expense_category_id', $labour->id)->sole()->category_name);
        $this->assertSame('13.8000', $frozen['total_cost']);
        $this->assertSame('9.8000', $frozen['stock_cost']);
        $this->assertSame('4.9000', $frozen['good_output_unit_cost']);
        $this->assertDatabaseHas('finished_product_stock_movements', [
            'source_type' => 'product_assembly_batch',
            'source_id' => $batch->id,
            'direction' => 'IN',
            'unit_cost' => 4.9,
        ]);
        $this->assertDatabaseCount('journal_entries', 0);

        $costSheets = app(AssemblyCostSheetService::class);
        $report = app(ProductAssemblyController::class)->show(
            Request::create('/assembly?cost_sheet=1'),
            $completed->id,
            $costSheets,
        );
        $sheet = $report->getData()['sheet'];
        $this->assertSame('7.0000', $sheet['sections']['DIRECT_MATERIAL']['total']);
        $this->assertSame('2.5000', $sheet['sections']['DIRECT_LABOUR']['total']);
        $this->assertSame('0.3000', $sheet['sections']['VARIABLE_OVERHEAD']['total']);
        $this->assertSame($frozen['total_cost'], $sheet['total']);
        $this->assertSame('12.0000', $sheet['dp_total']);
        $this->assertSame('4.0000', $sheet['sections']['NON_PRODUCTION_OVERHEAD']['total']);
        $this->assertSame('-1.8000', $sheet['net_gain']);
        $this->assertFalse($sheet['uses_current_prices']);
        $this->assertStringContainsString('Molding', $report->render());

        $register = app(AssemblyCostSheetReportController::class);
        $operator = new User(['branch_id' => $setup['branch']->id]);
        $request = Request::create('/cost-sheets/list', 'POST', ['search' => ['value' => 'FG-001']]);
        $request->setUserResolver(fn () => $operator);
        $rows = $register->listAjax($request)->getData(true);
        $this->assertSame(1, $rows['iTotalDisplayRecords']);
        $this->assertSame($completed->id, $rows['aaData'][0][0]);
        $this->assertStringContainsString($completed->batch_no, $rows['aaData'][0][1]);
        $this->assertStringContainsString('mdi:eye-outline', $rows['aaData'][0][6]);
        $request->merge(['finished_product_id' => $setup['product']->id, 'output_warehouse_id' => $setup['warehouse']->id]);
        $this->assertSame(1, $register->listAjax($request)->getData(true)['iTotalDisplayRecords']);
        $request->merge(['output_warehouse_id' => $setup['warehouse']->id + 1]);
        $this->assertSame(0, $register->listAjax($request)->getData(true)['iTotalDisplayRecords']);
        $request->merge(['output_warehouse_id' => $setup['warehouse']->id]);
        $this->assertSame($sheet, $register->show($request, $completed->id, $costSheets)->getData()['sheet']);

        $download = Request::create('/reporting/cost-sheets/'.$completed->id.'?download=csv');
        $download->setUserResolver(fn () => $operator);
        $csv = TestResponse::fromBaseResponse($register->show($download, $completed->id, $costSheets));
        $csv->assertDownload('cost-pricing-'.$completed->batch_no.'.csv');
        $csvContent = $csv->streamedContent();
        $this->assertStringContainsString('"Grand Total Cost",13.8000', $csvContent);
        $this->assertStringContainsString('"Estimated Gain at DP",-1.8000', $csvContent);

        $operator->branch_id = $setup['branch']->id + 1;
        $request->merge(['branch_id' => $setup['branch']->id]);
        $this->assertSame(0, $register->listAjax($request)->getData(true)['iTotalDisplayRecords']);
    }

    public function test_part_shortage_rolls_back_raw_material_consumption_and_output(): void
    {
        $setup = $this->setupAssembly('10', '1');
        $service = app(ProductAssemblyService::class);
        $batch = $service->createDraft(
            $this->header($setup, '2', '2'),
            $this->consumptions($setup, '2', '4'),
            [],
            null,
        );

        try {
            $service->complete($batch, null);
            $this->fail('Completion should fail when Part stock is insufficient.');
        } catch (InsufficientStockException) {
            // Expected: both component postings and output are one atomic transaction.
        }

        $this->assertSame(ProductAssemblyStatus::Draft, $batch->fresh()->status);
        $this->assertDatabaseHas('raw_material_stock_balances', [
            'raw_material_id' => $setup['raw_material']->id,
            'quantity' => 10,
        ]);
        $this->assertDatabaseMissing('raw_material_stock_movements', [
            'source_type' => 'product_assembly_batch',
            'source_id' => $batch->id,
        ]);
        $this->assertDatabaseMissing('finished_product_stock_balances', [
            'finished_product_id' => $setup['product']->id,
        ]);
    }

    /** @return array<string, mixed> */
    private function setupAssembly(string $rawStock, string $partStock): array
    {
        $unit = Unit::query()->create([
            'name' => 'Piece',
            'code' => 'PCS',
            'precision' => 0,
            'is_active' => true,
        ]);
        $rawCategory = RawMaterialCategory::query()->create([
            'code' => 'RAW',
            'name' => 'Raw Materials',
            'is_active' => true,
        ]);
        $partCategory = PartCategory::query()->create([
            'code' => 'PART',
            'name' => 'Parts',
            'is_active' => true,
        ]);
        $productCategory = FinishedProductCategory::query()->create([
            'code' => 'PRODUCT',
            'name' => 'Finished Products',
            'is_active' => true,
        ]);
        $rawMaterial = RawMaterial::query()->create([
            'material_code' => 'RM-001',
            'name' => 'Wire',
            'raw_material_category_id' => $rawCategory->id,
            'base_unit_id' => $unit->id,
            'material_kind' => 'MATERIAL',
            'is_active' => true,
        ]);
        $part = Part::query()->create([
            'part_code' => 'PT-001',
            'name' => 'Board',
            'part_category_id' => $partCategory->id,
            'base_unit_id' => $unit->id,
            'procurement_mode' => 'MAKE',
            'is_active' => true,
        ]);
        $product = FinishedProduct::query()->create([
            'product_code' => 'FG-001',
            'name' => 'Controller',
            'finished_product_category_id' => $productCategory->id,
            'base_unit_id' => $unit->id,
            'is_active' => true,
        ]);
        $branch = Branch::query()->create(['name' => 'Main', 'code' => 'MAIN', 'is_active' => true]);
        $warehouse = Warehouse::query()->create([
            'branch_id' => $branch->id,
            'name' => 'Production Store',
            'code' => 'PROD',
            'type' => 'production',
            'is_default' => true,
            'is_active' => true,
        ]);
        $bom = ProductBom::query()->create([
            'finished_product_id' => $product->id,
            'version' => 'V1',
            'output_quantity' => '1',
            'status' => 'ACTIVE',
            'effective_from' => today(),
        ]);
        $bom->items()->createMany([
            [
                'raw_material_id' => $rawMaterial->id,
                'unit_id' => $unit->id,
                'required_quantity' => '1',
                'base_quantity' => '1',
                'wastage_percent' => '0',
            ],
            [
                'part_id' => $part->id,
                'unit_id' => $unit->id,
                'required_quantity' => '2',
                'base_quantity' => '2',
                'wastage_percent' => '0',
            ],
        ]);
        RawMaterialStockBalance::query()->create([
            'raw_material_id' => $rawMaterial->id,
            'warehouse_id' => $warehouse->id,
            'quantity' => $rawStock,
            'version' => 1,
        ]);
        PartStockBalance::query()->create([
            'part_id' => $part->id,
            'warehouse_id' => $warehouse->id,
            'quantity' => $partStock,
            'version' => 1,
        ]);

        return [
            'unit' => $unit,
            'raw_material' => $rawMaterial,
            'part' => $part,
            'product' => $product,
            'branch' => $branch,
            'warehouse' => $warehouse,
            'bom' => $bom,
        ];
    }

    private function header(array $setup, string $planned, string $good): array
    {
        return [
            'product_bom_id' => $setup['bom']->id,
            'input_warehouse_id' => $setup['warehouse']->id,
            'output_warehouse_id' => $setup['warehouse']->id,
            'assembly_date' => today()->toDateString(),
            'planned_quantity' => $planned,
            'good_quantity' => $good,
            'reject_quantity' => '0',
            'qc_status' => 'PASSED',
        ];
    }

    private function consumptions(array $setup, string $rawQuantity, string $partQuantity): array
    {
        return [
            [
                'component_type' => 'RAW_MATERIAL',
                'raw_material_id' => $setup['raw_material']->id,
                'unit_id' => $setup['unit']->id,
                'quantity' => $rawQuantity,
            ],
            [
                'component_type' => 'PART',
                'part_id' => $setup['part']->id,
                'unit_id' => $setup['unit']->id,
                'quantity' => $partQuantity,
            ],
        ];
    }
}
