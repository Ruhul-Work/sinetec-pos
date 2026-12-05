<?php

namespace App\Http\Controllers\backend;

use App\Enums\Production\ProductAssemblyStatus;
use App\Http\Controllers\Controller;
use App\Models\backend\Branch;
use App\Models\backend\FinishedProduct;
use App\Models\backend\Warehouse;
use App\Models\Production\ProductAssemblyBatch;
use App\Services\Production\AssemblyCostSheetService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AssemblyCostSheetReportController extends Controller
{
    public function index(Request $request): View
    {
        $fixedBranchId = $this->fixedBranchId($request);
        $branches = Branch::query()
            ->when($fixedBranchId !== null, fn (Builder $query) => $query->whereKey($fixedBranchId))
            ->orderBy('name')->get(['id', 'name', 'code']);

        $completed = $this->completedBatches($request);
        $warehouses = Warehouse::query()
            ->whereIn('id', (clone $completed)->select('output_warehouse_id'))
            ->orderBy('name')->get(['id', 'name', 'code', 'branch_id']);
        $finishedProducts = FinishedProduct::query()
            ->whereHas('boms', fn (Builder $query) => $query->whereIn(
                'product_boms.id',
                (clone $completed)->select('product_bom_id'),
            ))
            ->orderBy('name')->get(['id', 'name', 'product_code']);

        return view('backend.modules.product_assembly.cost_sheet_index', compact(
            'branches', 'fixedBranchId', 'warehouses', 'finishedProducts',
        ));
    }

    public function listAjax(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'branch_id' => ['nullable', 'integer', 'min:1'],
            'output_warehouse_id' => ['nullable', 'integer', 'min:1'],
            'finished_product_id' => ['nullable', 'integer', 'min:1'],
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => ['nullable', 'date_format:Y-m-d'],
            'search.value' => ['nullable', 'string', 'max:200'],
        ]);
        $query = $this->completedBatches($request);
        $total = (clone $query)->count();
        if (filled($filters['branch_id'] ?? null)) {
            $query->where('product_assembly_batches.branch_id', $filters['branch_id']);
        }
        if (filled($filters['output_warehouse_id'] ?? null)) {
            $query->where('output_warehouse_id', $filters['output_warehouse_id']);
        }
        if (filled($filters['finished_product_id'] ?? null)) {
            $query->whereHas('bom', fn (Builder $bom) => $bom->where('finished_product_id', $filters['finished_product_id']));
        }
        if (filled($filters['date_from'] ?? null)) {
            $query->where('assembly_date', '>=', $filters['date_from']);
        }
        if (filled($filters['date_to'] ?? null)) {
            $query->where('assembly_date', '<=', $filters['date_to']);
        }
        $search = trim($filters['search']['value'] ?? '');
        if ($search !== '') {
            $query->where(function (Builder $query) use ($search): void {
                $term = '%'.$search.'%';
                $query->whereLike('batch_no', $term)
                    ->orWhereHas('bom.finishedProduct', function (Builder $product) use ($term): void {
                        $product->whereLike('name', $term)->orWhereLike('product_code', $term);
                    });
            });
        }
        $filtered = (clone $query)->count();
        $length = min(100, max(1, $request->integer('length', 10)));
        $start = max(0, $request->integer('start'));
        $rows = $query->with(['bom.finishedProduct.baseUnit', 'branch', 'outputWarehouse'])
            ->orderByDesc('assembly_date')->orderByDesc('id')
            ->offset($start)->limit($length)->get();

        return response()->json([
            'draw' => $request->integer('draw'),
            'iTotalRecords' => $total,
            'iTotalDisplayRecords' => $filtered,
            'aaData' => $rows->map(function (ProductAssemblyBatch $batch): array {
                $product = $batch->bom?->finishedProduct;
                $quantity = number_format((float) $batch->good_quantity, 3);
                $url = route('reporting.cost-sheets.show', $batch);

                return [
                    $batch->id,
                    '<strong class="text-primary-600">'.e($batch->batch_no).'</strong>',
                    e($product?->name ?? '—').'<br><code>'.e($product?->product_code ?? '').'</code>',
                    e($batch->branch?->name ?? '—').'<br><small class="text-muted">'.e($batch->outputWarehouse?->name ?? '').'</small>',
                    e($batch->assembly_date->format('d M Y')),
                    e(trim($quantity.' '.$product?->baseUnit?->code)),
                    '<a class="btn btn-outline-primary btn-sm app-action-button" href="'.e($url).'">'
                        .'<iconify-icon icon="mdi:eye-outline" aria-hidden="true"></iconify-icon><span>View Sheet</span></a>',
                ];
            })->all(),
        ]);
    }

    public function show(Request $request, int $productAssembly, AssemblyCostSheetService $costSheets): View|StreamedResponse
    {
        $batch = $this->completedBatches($request)->with('branch')->findOrFail($productAssembly);

        if ($request->query('download') === 'csv') {
            return $costSheets->downloadCsv($batch);
        }

        return view('backend.modules.product_assembly.cost_sheet', [
            'batch' => $batch,
            'sheet' => $costSheets->build($batch),
            'backUrl' => route('reporting.cost-sheets.index'),
            'downloadUrl' => route('reporting.cost-sheets.show', ['productAssembly' => $batch->id, 'download' => 'csv']),
        ]);
    }

    private function completedBatches(Request $request): Builder
    {
        $branchId = $this->fixedBranchId($request);

        return ProductAssemblyBatch::query()->where('status', ProductAssemblyStatus::Completed)
            ->when($branchId !== null, fn (Builder $query) => $query->where('product_assembly_batches.branch_id', $branchId));
    }

    private function fixedBranchId(Request $request): ?int
    {
        $user = $request->user();

        return $user?->isSuper() ? current_branch_id() : (int) ($user?->branch_id ?? 0);
    }
}
