<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\backend\ProductAttribute;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProductAttributeController extends Controller
{
    public function index(): View
    {
        return view('backend.modules.product_attribute.index', [
            'kinds' => ProductAttribute::KINDS,
        ]);
    }

    public function listAjax(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'kind' => ['nullable', Rule::in(array_keys(ProductAttribute::KINDS))],
            'search.value' => ['nullable', 'string', 'max:120'],
        ]);
        $query = ProductAttribute::query();
        $total = (clone $query)->count();
        $kind = $filters['kind'] ?? null;
        if (filled($kind)) {
            $query->where('kind', $kind);
        }
        $search = trim($filters['search']['value'] ?? '');
        if ($search !== '') {
            $query->where(function ($query) use ($search): void {
                $query->whereLike('name', '%'.$search.'%')->orWhereLike('kind', '%'.$search.'%');
            });
        }
        $filtered = (clone $query)->count();
        $column = [1 => 'name', 2 => 'kind'][$request->integer('order.0.column')] ?? null;
        $direction = $request->input('order.0.dir') === 'desc' ? 'desc' : 'asc';
        $length = $request->integer('length', 10);
        $rows = $query->orderBy($column ?? 'name', $column === null ? 'asc' : $direction)
            ->orderBy('id')
            ->skip(max(0, $request->integer('start')))
            ->take($length === -1 ? 1000 : min(1000, max(1, $length)))
            ->get(['id', 'kind', 'name']);
        $canEdit = $request->user()?->canDo('inventory.product-attributes.editModal', 'edit') ?? false;

        return response()->json([
            'draw' => $request->integer('draw'),
            'iTotalRecords' => $total,
            'iTotalDisplayRecords' => $filtered,
            'aaData' => $rows->map(function (ProductAttribute $attribute) use ($canEdit): array {
                $action = '';
                if ($canEdit) {
                    $url = route('inventory.product-attributes.editModal', $attribute);
                    $action = '<button type="button" class="btn p-0 border-0 w-32-px h-32-px rounded-circle d-inline-flex'
                        .' align-items-center justify-content-center bg-success-focus text-success-main AjaxModal"'
                        .' data-ajax-modal="'.e($url).'" data-onsuccess="reloadProductAttributes"'
                        .' title="Rename '.e($attribute->name).'" aria-label="Rename '.e($attribute->name).'">'
                        .'<iconify-icon icon="lucide:edit" aria-hidden="true"></iconify-icon></button>';
                }

                return [
                    $attribute->id,
                    e($attribute->name),
                    ProductAttribute::KINDS[$attribute->kind],
                    $action,
                ];
            })->all(),
        ]);
    }

    public function createModal(string $kind): View
    {
        return $this->form(new ProductAttribute(['kind' => $kind]));
    }

    public function editModal(ProductAttribute $attribute): View
    {
        return $this->form($attribute);
    }

    public function store(Request $request, string $kind): JsonResponse
    {
        return $this->save($request, new ProductAttribute(['kind' => $kind]));
    }

    public function update(Request $request, ProductAttribute $attribute): JsonResponse
    {
        return $this->save($request, $attribute);
    }

    private function form(ProductAttribute $attribute): View
    {
        abort_unless(isset(ProductAttribute::KINDS[$attribute->kind]), 404);

        return view('backend.modules.product_attribute.modal', [
            'attribute' => $attribute,
            'label' => ProductAttribute::KINDS[$attribute->kind],
        ]);
    }

    private function save(Request $request, ProductAttribute $attribute): JsonResponse
    {
        abort_unless(isset(ProductAttribute::KINDS[$attribute->kind]), 404);
        $data = $request->validate(['name' => ['required', 'string', 'max:120']]);
        $name = Str::squish($data['name']);
        if ($name === '') {
            throw ValidationException::withMessages(['name' => 'Enter a name.']);
        }

        try {
            $attribute->fill(['name' => $name, 'name_key' => Str::lower($name)])->save();
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['name' => 'This name already exists in this list.']);
        }

        return response()->json([
            'success' => true, 'msg' => 'Product attribute saved.', 'id' => $attribute->id,
        ], $attribute->wasRecentlyCreated ? 201 : 200);
    }
}
