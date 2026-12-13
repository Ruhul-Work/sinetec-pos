@extends('backend.layouts.master')

@section('meta')
  <title>Product Attributes</title>
@endsection

@section('content')
  <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
    <div>
      <div class="d-flex align-items-center gap-2">
        <h6 class="fw-semibold mb-0">Product Attributes</h6>
        <x-backend.page-note title="Using product attributes" label="How product attributes work" align="start">
          Add Model, Type and Color values here, then assign them to each SKU in Finished Products.
          Selecting one of these filters in POS shows the matching SKUs.
          Renaming an attribute updates its label on linked products.
        </x-backend.page-note>
      </div>
      <p class="text-muted m-0">Manage the models, types and colors used to find finished products in POS.</p>
    </div>
    <nav class="ms-auto" aria-label="Breadcrumb">
      <ol class="d-flex align-items-center gap-2 list-unstyled mb-0">
        <li class="fw-medium">
          <a href="{{ route('backend.dashboard') }}" class="d-flex align-items-center gap-1 hover-text-primary">
            <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg" aria-hidden="true"></iconify-icon>
            Dashboard
          </a>
        </li>
        <li aria-hidden="true">-</li>
        <li class="fw-medium" aria-current="page">Product Attributes</li>
      </ol>
    </nav>
  </div>
  <div class="card basic-data-table">
    <div class="card-header d-flex align-items-center justify-content-between gap-3 flex-wrap">
      <h5 class="card-title mb-0">Attribute List</h5>
      <div class="actions-bar d-flex align-items-center gap-2 flex-wrap">
        <select id="productAttributeKindFilter" class="form-select form-select-sm w-auto" aria-label="Attribute kind">
          <option value="">All Attributes</option>
          @foreach ($kinds as $kind => $label)
            <option value="{{ $kind }}">{{ $label }}</option>
          @endforeach
        </select>
        <div class="search-set">
          <div id="tableSearch" class="search-input"></div>
        </div>
        @perm('inventory.product-attributes.createModal', 'add')
          <div class="dropdown">
            <button type="button" class="btn btn-primary btn-sm app-action-button dropdown-toggle"
              data-bs-toggle="dropdown" aria-expanded="false">
              <iconify-icon icon="mdi:plus"></iconify-icon>
              <span>Add Attribute</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
              @foreach ($kinds as $kind => $label)
                <li>
                  <button type="button" class="dropdown-item AjaxModal"
                    data-ajax-modal="{{ route('inventory.product-attributes.createModal', $kind) }}"
                    data-onsuccess="reloadProductAttributes">
                    Add {{ $label }}
                  </button>
                </li>
              @endforeach
            </ul>
          </div>
        @endperm
      </div>
    </div>
    <div class="card-body">
      <table class="table bordered-table table-scroll mb-0 AjaxDataTable w-100" id="productAttributesTable">
        <thead>
          <tr>
            <th>S.L.</th>
            <th>Name</th>
            <th>Attribute Kind</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
  </div>
@endsection

@section('script')
  <script>
    var DATATABLE_URL = @json(route('inventory.product-attributes.list.ajax'));
    const attributeFilter = $('#productAttributeKindFilter');
    const attributesTable = $('#productAttributesTable');

    $(document).on('preXhr.dt', '#productAttributesTable', function (event, settings, data) {
      data.kind = attributeFilter.val();
    });

    attributeFilter.on('change', function () {
      attributesTable.DataTable().ajax.reload();
    });

    window.reloadProductAttributes = function () {
      attributesTable.DataTable().ajax.reload(null, false);
    };
  </script>
@endsection
