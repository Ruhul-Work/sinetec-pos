@extends('backend.layouts.master')

@section('meta')
  <title>Cost &amp; Pricing Sheets</title>
@endsection

@section('content')
  <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
    <h6 class="fw-semibold mb-0">Cost &amp; Pricing Sheets</h6>
    @perm('reporting.dashboard.index')
      <a href="{{ route('reporting.dashboard.index') }}" class="btn btn-outline-secondary btn-sm app-action-button">
        <iconify-icon icon="mdi:arrow-left"></iconify-icon>
        <span>Back to Reporting</span>
      </a>
    @endperm
  </div>

  <div class="card mb-24">
    <div class="card-header d-flex align-items-center justify-content-between gap-2 flex-wrap">
      <h5 class="card-title mb-0">Report Filters</h5>
      <button class="btn btn-outline-secondary btn-sm app-action-button" id="resetCostSheetFilters" type="button">
        <iconify-icon icon="mdi:filter-remove-outline"></iconify-icon>
        <span>Reset Filters</span>
      </button>
    </div>
    <div class="card-body">
      <form id="costSheetFilters" class="row gy-3 align-items-end">
        <div class="col-md-4 col-xl-2">
          <label for="costSheetBranch" class="form-label">Branch</label>
          <select id="costSheetBranch" class="form-select form-select-sm js-s2" @disabled($fixedBranchId !== null)>
            @if ($fixedBranchId === null)
              <option value="">All Branches</option>
            @endif
            @foreach ($branches as $branch)
              <option value="{{ $branch->id }}">{{ $branch->name }} ({{ $branch->code }})</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4 col-xl-2">
          <label for="costSheetFrom" class="form-label">From Date</label>
          <input id="costSheetFrom" type="date" class="form-control form-control-sm">
        </div>
        <div class="col-md-4 col-xl-2">
          <label for="costSheetTo" class="form-label">To Date</label>
          <input id="costSheetTo" type="date" class="form-control form-control-sm">
        </div>
        <div class="col-md-4 col-xl-2">
          <label for="costSheetWarehouse" class="form-label">Output Warehouse</label>
          <select id="costSheetWarehouse" class="form-select form-select-sm js-s2">
            <option value="">All Warehouses</option>
            @foreach ($warehouses as $warehouse)
              <option value="{{ $warehouse->id }}">{{ $warehouse->name }} ({{ $warehouse->code }})</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4 col-xl-2">
          <label for="costSheetProduct" class="form-label">Finished Product</label>
          <select id="costSheetProduct" class="form-select form-select-sm js-s2">
            <option value="">All Products</option>
            @foreach ($finishedProducts as $product)
              <option value="{{ $product->id }}">{{ $product->name }} ({{ $product->product_code }})</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4 col-xl-2">
          <button class="btn btn-primary btn-sm app-primary-action app-action-button w-100" type="submit">
            <iconify-icon icon="mdi:magnify"></iconify-icon>
            <span>Run Report</span>
          </button>
        </div>
      </form>
    </div>
  </div>

  <div class="card">
    <div class="card-header d-flex align-items-center justify-content-between gap-3 flex-wrap">
      <div class="d-flex align-items-center gap-2">
        <h5 class="card-title mb-0">Posted Assembly Entries</h5>
        <x-backend.field-note label="Finding a cost sheet">
          Search by production reference, finished product name or SKU.
        </x-backend.field-note>
      </div>
      <div class="search-set">
        <div id="tableSearch" class="search-input"></div>
      </div>
    </div>
    <div class="card-body">
      <table class="table bordered-table table-scroll mb-0 AjaxDataTable w-100" id="costSheetTable">
        <thead>
          <tr>
            <th data-orderable="false">S.L.</th>
            <th data-orderable="false">Production Ref.</th>
            <th data-orderable="false">Finished Product</th>
            <th data-orderable="false">Location</th>
            <th data-orderable="false">Assembly Date</th>
            <th data-orderable="false">Good Output</th>
            <th data-orderable="false">Action</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
  </div>
@endsection

@section('script')
  <script>
    var DATATABLE_URL = @json(route('reporting.cost-sheets.list.ajax'));

    const costSheetFilters = $('#costSheetFilters');
    const costSheetBranch = $('#costSheetBranch');
    const costSheetFrom = $('#costSheetFrom');
    const costSheetTo = $('#costSheetTo');
    S2.auto(costSheetFilters);

    $(document).on('preXhr.dt', '#costSheetTable', function (event, settings, data) {
      Object.assign(data, {
        branch_id: costSheetBranch.prop('disabled') ? '' : costSheetBranch.val(),
        output_warehouse_id: $('#costSheetWarehouse').val(),
        finished_product_id: $('#costSheetProduct').val(),
        date_from: costSheetFrom.val(),
        date_to: costSheetTo.val(),
      });
    });

    costSheetFilters.on('submit', function (event) {
      event.preventDefault();
      $('#costSheetTable').DataTable().ajax.reload();
    });

    $('#resetCostSheetFilters').on('click', function () {
      costSheetFilters[0].reset();
      costSheetFilters.find('.js-s2').trigger('change.select2');
      $('#costSheetTable').DataTable().search('').draw();
    });
  </script>
@endsection
