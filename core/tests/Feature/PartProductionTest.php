<?php

namespace Tests\Feature;

use App\Enums\Production\PartProductionStatus;
use App\Exceptions\Inventory\InsufficientStockException;
use App\Http\Controllers\backend\PartController;
use App\Http\Controllers\backend\PartProductionController;
use App\Models\backend\Branch;
use App\Models\backend\Part;
use App\Models\backend\PartCategory;
use App\Models\backend\ProductAttribute;
use App\Models\backend\RawMaterial;
use App\Models\backend\RawMaterialCategory;
use App\Models\backend\Role;
use App\Models\backend\Unit;
use App\Models\backend\User;
use App\Models\backend\Warehouse;
use App\Models\Inventory\RawMaterialStockMovement;
use App\Models\Production\PartBom;
use App\Models\Production\PartProductionBatch;
use App\Models\Production\ProductionExpenseCategory;
use App\Services\Production\PartBomService;
use App\Services\Production\PartProductionService;
use Database\Seeders\ProductionFoundationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class PartProductionTest extends TestCase
{
    use RefreshDatabase;

    public function test_part_form_creates_initial_recipe_and_posts_a_production_entry_once(): void
    {
        $setup = $this->productionSetup('10');
        $this->seed(ProductionFoundationSeeder::class);
        $user = $this->superUser();
        $color = ProductAttribute::create(['kind' => 'color', 'name' => 'Black', 'name_key' => 'black']);
        $line = ['raw_material_id' => $setup['raw_material']->id, 'unit_id' => $setup['unit']->id];
        $request = Request::create('/', 'POST', [
            'part_code' => 'NEW-PT',
            'name' => 'New Part',
            'part_category_id' => $setup['part']->part_category_id,
            'base_unit_id' => $setup['unit']->id,
            'is_active' => true,
            'procurement_mode' => 'MAKE',
            'color_id' => $color->id,
            'create_initial_recipe' => true,
            'output_quantity' => '1',
            'labour_unit_rate' => '2',
            'electricity_unit_rate' => '0.5',
            'lines' => [$line + ['required_quantity' => '1']],
        ]);
        $request->setUserResolver(fn () => $user);
        $this->actingAs($user)->get(route('inventory.parts.create'))->assertOk()
            ->assertSee('Part Details')->assertSee('Initial Recipe');
        $this->getJson(route('inventory.parts.recipe-materials'))
            ->assertOk()->assertJsonPath('results.0.id', $setup['raw_material']->id);
        $this->getJson(route('inventory.parts.recipe-material-units', $setup['raw_material']))
            ->assertOk()->assertJsonPath('units.0.id', $setup['unit']->id);
        $this->from(route('inventory.parts.create'))
            ->post(route('inventory.parts.store'), array_replace($request->all(), ['name' => '', 'form_context' => 'page']))
            ->assertRedirect(route('inventory.parts.create'))->assertSessionHasErrors('name');
        $parts = app(PartController::class);
        $estimateRequest = Request::create('/', 'POST', $request->all() + ['warehouse_id' => $setup['warehouse']->id]);
        $estimateRequest->setUserResolver(fn () => $user);
        $recipes = app(PartBomService::class);
        $this->assertNull($parts->recipeEstimate($estimateRequest, $recipes)->getData(true)['material_unit_cost']);
        RawMaterialStockMovement::query()->create([
            'raw_material_id' => $setup['raw_material']->id,
            'branch_id' => $setup['branch']->id,
            'warehouse_id' => $setup['warehouse']->id,
            'movement_at' => now(),
            'movement_type' => 'OPENING',
            'direction' => 'IN',
            'quantity' => '10',
            'unit_cost' => '3',
            'source_type' => 'test_opening',
            'source_id' => 1,
            'posting_key' => 'test:initial-recipe-cost',
        ]);
        $this->assertSame('3.000000', $parts->recipeEstimate($estimateRequest, $recipes)->getData(true)['material_unit_cost']);
        $this->postJson(route('inventory.parts.recipe-estimate'), array_replace($estimateRequest->all(), ['output_quantity' => '2']))
            ->assertOk()
            ->assertJsonPath('material_unit_cost', '1.500000')
            ->assertJsonPath('estimated_unit_cost', '4.0000')
            ->assertJsonPath('estimated_recipe_total', '8.0000');
        $this->post(route('inventory.parts.store'), $request->all() + ['form_context' => 'page'])
            ->assertRedirect(route('inventory.parts.index'))->assertSessionHas('recipe_url');
        $partId = Part::query()->where('part_code', 'NEW-PT')->sole()->id;
        $this->assertDatabaseHas('parts', ['id' => $partId, 'color_id' => $color->id]);
        $bom = PartBom::query()->where('part_id', $partId)->sole();
        $this->assertSame('DRAFT', $bom->status);
        $this->assertSame('0.500000', $bom->electricity_unit_rate);
        $bom = $recipes->activate($bom);
        $controller = app(PartProductionController::class);
        $plan = $controller->bomPlan(Request::create('/', 'GET', ['planned_quantity' => '2']), $bom)->getData(true);
        $this->assertSame(['2.000000', '0.500000'], array_column($plan['default_expenses'], 'unit_rate'));

        $post = Request::create('/', 'POST', [
            'part_bom_id' => $bom->id,
            'input_warehouse_id' => $setup['warehouse']->id,
            'output_warehouse_id' => $setup['warehouse']->id,
            'production_date' => today()->toDateString(),
            'good_quantity' => '2',
            'consumptions' => [$line + ['quantity' => '2']],
            'expenses' => $plan['default_expenses'],
            'creation_token' => (string) Str::uuid(),
            'post' => 1,
        ]);
        $post->setUserResolver(fn () => $user);
        $first = $controller->store($post);
        $retry = $controller->store($post);
        $entry = PartProductionBatch::query()->sole();
        $this->assertSame(PartProductionStatus::Completed, $entry->status);
        $this->assertSame($first->getTargetUrl(), $retry->getTargetUrl());
        $this->assertDatabaseCount('part_stock_movements', 1);
    }

    public function test_completing_part_production_consumes_raw_material_and_receives_good_part(): void
    {
        $setup = $this->productionSetup('10');
        $service = app(PartProductionService::class);

        $batch = $service->createDraft(
            $this->header($setup, '2', '2', '0', 'PASSED'),
            [[
                'raw_material_id' => $setup['raw_material']->id,
                'unit_id' => $setup['unit']->id,
                'quantity' => '2',
            ]],
            [],
            null,
        );

        $completed = $service->complete($batch, null);

        $this->assertSame(PartProductionStatus::Completed, $completed->status);
        $this->assertDatabaseHas('raw_material_stock_balances', [
            'raw_material_id' => $setup['raw_material']->id,
            'warehouse_id' => $setup['warehouse']->id,
            'quantity' => 8,
        ]);
        $this->assertDatabaseHas('part_stock_balances', [
            'part_id' => $setup['part']->id,
            'warehouse_id' => $setup['warehouse']->id,
            'quantity' => 2,
        ]);
        $this->assertDatabaseHas('raw_material_stock_movements', [
            'source_type' => 'part_production_batch',
            'source_id' => $batch->id,
            'movement_type' => 'PART_PRODUCTION_CONSUMPTION',
            'direction' => 'OUT',
            'quantity' => 2,
        ]);
        $this->assertDatabaseHas('part_stock_movements', [
            'source_type' => 'part_production_batch',
            'source_id' => $batch->id,
            'movement_type' => 'PART_PRODUCTION_OUTPUT',
            'direction' => 'IN',
            'quantity' => 2,
        ]);
    }

    public function test_insufficient_raw_material_rolls_back_the_entire_completion(): void
    {
        $setup = $this->productionSetup('1');
        $service = app(PartProductionService::class);

        $batch = $service->createDraft(
            $this->header($setup, '2', '2', '0', 'PASSED'),
            [[
                'raw_material_id' => $setup['raw_material']->id,
                'unit_id' => $setup['unit']->id,
                'quantity' => '2',
            ]],
            [],
            null,
        );

        try {
            $service->complete($batch, null);
            $this->fail('Completion should fail when raw material stock is insufficient.');
        } catch (InsufficientStockException) {
            // Expected: the stock engine rejects the OUT posting atomically.
        }

        $this->assertSame(PartProductionStatus::Draft, $batch->fresh()->status);
        $this->assertDatabaseHas('raw_material_stock_balances', [
            'raw_material_id' => $setup['raw_material']->id,
            'warehouse_id' => $setup['warehouse']->id,
            'quantity' => 1,
        ]);
        $this->assertDatabaseMissing('part_stock_balances', [
            'part_id' => $setup['part']->id,
            'warehouse_id' => $setup['warehouse']->id,
        ]);
        $this->assertDatabaseMissing('raw_material_stock_movements', [
            'source_type' => 'part_production_batch',
            'source_id' => $batch->id,
        ]);
    }

    public function test_production_cost_is_retained_for_reporting_without_creating_a_finance_journal(): void
    {
        $setup = $this->productionSetup('10');
        $this->seed(ProductionFoundationSeeder::class);

        RawMaterialStockMovement::query()->create([
            'raw_material_id' => $setup['raw_material']->id,
            'branch_id' => $setup['branch']->id,
            'warehouse_id' => $setup['warehouse']->id,
            'movement_at' => now(),
            'movement_type' => 'OPENING',
            'direction' => 'IN',
            'quantity' => '10.000000',
            'unit_cost' => '5.0000',
            'source_type' => 'test_opening',
            'source_id' => 1,
            'posting_key' => 'test:raw-material-opening:1',
        ]);

        $labour = ProductionExpenseCategory::query()
            ->where('code', 'DIRECT_LABOUR')
            ->firstOrFail();
        $service = app(PartProductionService::class);
        $batch = $service->createDraft(
            $this->header($setup, '2', '2', '0', 'PASSED'),
            [[
                'raw_material_id' => $setup['raw_material']->id,
                'unit_id' => $setup['unit']->id,
                'quantity' => '2',
            ]],
            [[
                'production_expense_category_id' => $labour->id,
                'amount' => '3',
                'note' => 'Estimated labour allocation',
            ]],
            null,
        );

        $draftPreview = $service->materialCostPreview($batch);
        $completed = $service->complete($batch, null);
        $completedPreview = $service->materialCostPreview($completed);

        $this->assertTrue($draftPreview['is_estimate']);
        $this->assertSame('10.0000', $draftPreview['material_cost']);
        $this->assertSame('3.0000', $draftPreview['expense_cost']);
        $this->assertSame('6.5000', $draftPreview['good_output_unit_cost']);
        $this->assertFalse($completedPreview['is_estimate']);
        $this->assertSame('13.0000', $completedPreview['total_cost']);
        $this->assertDatabaseHas('part_stock_movements', [
            'source_type' => 'part_production_batch',
            'source_id' => $batch->id,
            'direction' => 'IN',
            'unit_cost' => 6.5,
        ]);
        $this->assertDatabaseMissing('journal_entries', [
            'source_type' => 'part_production_batch',
            'source_id' => $batch->id,
        ]);
    }

    public function test_per_part_electricity_is_calculated_on_server_and_kept_after_completion(): void
    {
        $setup = $this->productionSetup('10');
        $this->seed(ProductionFoundationSeeder::class);
        $electricity = ProductionExpenseCategory::query()->where('code', 'PRODUCTION_POWER')->firstOrFail();
        $header = $this->header($setup, '3', '2', '1', 'PARTIAL');
        $consumptions = [[
            'raw_material_id' => $setup['raw_material']->id,
            'unit_id' => $setup['unit']->id,
            'quantity' => '3',
        ]];
        $response = app(PartProductionController::class)->store(Request::create('/production/part-productions', 'POST', $header + [
            'consumptions' => $consumptions,
            'expenses' => [[
                'production_expense_category_id' => $electricity->id,
                'allocation_basis' => 'PER_UNIT',
                'unit_rate' => '0.200125',
                'cost_quantity' => '3',
                'amount' => '99',
            ]],
        ]));
        $batch = PartProductionBatch::query()->sole();
        $this->assertSame(route('production.part-productions.show', $batch), $response->getTargetUrl());

        $service = app(PartProductionService::class);
        $completed = $service->complete($batch, null);
        $electricity->update(['name' => 'Renamed electricity category']);

        $cost = $completed->expenses()->sole();
        $this->assertSame('PER_UNIT', $cost->allocation_basis);
        $this->assertSame('0.200125', $cost->unit_rate);
        $this->assertSame('3.000000', $cost->cost_quantity);
        $this->assertSame('0.6004', $cost->amount);
        $this->assertSame('Production Electricity / Power', $cost->category_name);
        $this->assertDatabaseHas('part_stock_movements', [
            'source_type' => 'part_production_batch',
            'source_id' => $batch->id,
            'direction' => 'IN',
            'unit_cost' => 0.3002,
        ]);
        $this->assertDatabaseCount('journal_entries', 0);
    }

    public function test_production_list_shows_report_only_cost_without_a_settlement_action(): void
    {
        $setup = $this->productionSetup('10');
        $this->seed(ProductionFoundationSeeder::class);
        $labour = ProductionExpenseCategory::query()->where('code', 'DIRECT_LABOUR')->firstOrFail();
        $service = app(PartProductionService::class);
        $batch = $service->createDraft(
            $this->header($setup, '1', '1', '0', 'PASSED'),
            [[
                'raw_material_id' => $setup['raw_material']->id,
                'unit_id' => $setup['unit']->id,
                'quantity' => '1',
            ]],
            [[
                'production_expense_category_id' => $labour->id,
                'amount' => '4',
            ]],
            null,
        );
        $service->complete($batch, null);

        $user = $this->superUser();
        $request = Request::create('/production/part-productions/list', 'POST', [
            'draw' => 1,
            'start' => 0,
            'length' => 10,
            'order' => [['column' => 0, 'dir' => 'desc']],
        ]);
        $request->setUserResolver(fn (): User => $user);

        $response = app(PartProductionController::class)->listAjax($request)->getData(true);
        $html = implode(' ', $response['aaData'][0]);

        $this->assertStringContainsString('Report only', $html);
        $this->assertStringNotContainsString('Settle production costs', $html);
    }

    /** @return array<string, mixed> */
    private function productionSetup(string $openingQuantity): array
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
        $rawMaterial = RawMaterial::query()->create([
            'material_code' => 'RM-001',
            'name' => 'Copper Wire',
            'raw_material_category_id' => $rawCategory->id,
            'base_unit_id' => $unit->id,
            'material_kind' => 'MATERIAL',
            'is_active' => true,
        ]);
        $part = Part::query()->create([
            'part_code' => 'PT-001',
            'name' => 'Cable Assembly',
            'part_category_id' => $partCategory->id,
            'base_unit_id' => $unit->id,
            'procurement_mode' => 'MAKE',
            'is_active' => true,
        ]);
        $branch = Branch::query()->create([
            'name' => 'Main Branch',
            'code' => 'MAIN',
            'is_active' => true,
        ]);
        $warehouse = Warehouse::query()->create([
            'branch_id' => $branch->id,
            'name' => 'Production Store',
            'code' => 'PROD',
            'type' => 'production',
            'is_default' => true,
            'is_active' => true,
        ]);

        $bom = app(PartBomService::class)->createDraft([
            'part_id' => $part->id,
            'version' => 'V1',
            'output_quantity' => '1',
            'effective_from' => null,
            'effective_to' => null,
        ], [[
            'raw_material_id' => $rawMaterial->id,
            'unit_id' => $unit->id,
            'required_quantity' => '1',
            'wastage_percent' => '0',
        ]], null);
        $bom = app(PartBomService::class)->activate($bom);

        DB::table('raw_material_stock_balances')->insert([
            'raw_material_id' => $rawMaterial->id,
            'warehouse_id' => $warehouse->id,
            'quantity' => $openingQuantity,
            'version' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return [
            'unit' => $unit,
            'raw_material' => $rawMaterial,
            'part' => $part,
            'branch' => $branch,
            'warehouse' => $warehouse,
            'bom' => $bom,
        ];
    }

    /** @param array<string, mixed> $setup */
    private function header(
        array $setup,
        string $planned,
        string $good,
        string $reject,
        string $qcStatus,
    ): array {
        /** @var PartBom $bom */
        $bom = $setup['bom'];

        return [
            'part_bom_id' => $bom->id,
            'input_warehouse_id' => $setup['warehouse']->id,
            'output_warehouse_id' => $setup['warehouse']->id,
            'production_date' => now()->toDateString(),
            'planned_quantity' => $planned,
            'good_quantity' => $good,
            'reject_quantity' => $reject,
            'qc_status' => $qcStatus,
            'qc_note' => null,
        ];
    }

    private function superUser(): User
    {
        $role = Role::query()->create([
            'name' => 'Super Administrator',
            'key' => 'super-administrator',
            'is_super' => true,
        ]);

        return User::query()->create([
            'name' => 'Administrator',
            'email' => 'admin@example.test',
            'password' => bcrypt('password'),
            'role_id' => $role->id,
            'status' => true,
        ]);
    }
}
