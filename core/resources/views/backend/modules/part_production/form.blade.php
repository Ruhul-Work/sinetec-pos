@extends('backend.layouts.master')

@php
  $editing = $method === 'PUT';

  $initialConsumptions = old('consumptions');
  if ($initialConsumptions === null && $batch->relationLoaded('consumptions')) {
      $initialConsumptions = $batch->consumptions->map(fn ($line) => [
          'raw_material_id' => $line->raw_material_id,
          'raw_material_name' => $line->rawMaterial?->name,
          'raw_material_code' => $line->rawMaterial?->material_code,
          'unit_id' => $line->unit_id,
          'unit_name' => $line->unit?->name,
          'unit_code' => $line->unit?->code,
          'base_unit_code' => $line->rawMaterial?->baseUnit?->code,
          'quantity' => $line->quantity,
          'base_quantity' => $line->base_quantity,
          'available_quantity' => null,
          'wastage_percent' => null,
      ])->values()->all();
  }
  $initialConsumptions ??= [];

  $initialExpenses = old('expenses');
  if ($initialExpenses === null && $batch->relationLoaded('expenses')) {
      $initialExpenses = $batch->expenses->map(fn ($line) => [
          'production_expense_category_id' => $line->production_expense_category_id,
          'amount' => $line->amount,
          'allocation_basis' => $line->allocation_basis,
          'unit_rate' => $line->unit_rate,
          'cost_quantity' => $line->cost_quantity,
          'note' => $line->note,
      ])->values()->all();
  }
  $initialExpenses ??= [];

  $compactQuantity = function ($value): string {
      $formatted = number_format((float) ($value ?? 0), 6, '.', '');

      return rtrim(rtrim($formatted, '0'), '.') ?: '0';
  };
@endphp

@section('meta')
  <title>{{ $title }}</title>
@endsection

@section('content')
  <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
    <div>
      <div class="d-flex align-items-center gap-2">
        <h6 class="fw-semibold mb-0">{{ $title }}</h6>
        <x-backend.page-note title="How Part Production works" label="View production rules" align="start">
          Select an active Part Recipe and enter the good and rejected quantities to scale its materials.
          Stock updates when you complete production. Recorded production costs are used for reporting.
        </x-backend.page-note>
      </div>
      <p class="text-muted m-0">Enter the output, review material usage and post production.</p>
    </div>
    <a href="{{ route('production.part-productions.index') }}" class="btn btn-outline-secondary btn-sm px-14 py-8 radius-8 app-action-button">
      <iconify-icon icon="mdi:arrow-left"></iconify-icon>
      <span>Back to list</span>
    </a>
  </div>

  @if ($errors->any())
    <div class="alert alert-danger">
      <strong>Please correct the highlighted production information.</strong>
      <ul class="mb-0 mt-1">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="{{ $action }}" id="partProductionForm" class="production-entry-form">
    @csrf
    @unless ($editing)
      <input type="hidden" name="creation_token" value="{{ old('creation_token', (string) \Illuminate\Support\Str::uuid()) }}">
    @endunless
    @if ($editing)
      @method('PUT')
    @endif

    <div class="card mb-24">
      <div class="card-header">
        <h5 class="card-title mb-0">Production Information</h5>
      </div>
      <div class="card-body">
        <div class="row g-3 production-entry-header-grid">
          <div class="col-md-6 col-lg-5">
            <label for="productionBom" class="form-label">Active Part Recipe <span class="text-danger">*</span></label>
            <select name="part_bom_id" id="productionBom" class="form-select form-select-sm js-s2" required>
              <option value="">Select active Part Recipe</option>
              @foreach ($boms as $bom)
                <option value="{{ $bom->id }}" @selected((int) old('part_bom_id', $batch->part_bom_id) === $bom->id)>
                  {{ $bom->part?->name }} ({{ $bom->part?->part_code }}) — {{ $bom->version }}
                </option>
              @endforeach
            </select>
          </div>

          <div class="col-md-6 col-lg-3">
            <label for="productionDate" class="form-label">Production Date <span class="text-danger">*</span></label>
            <input
              id="productionDate"
              type="date"
              name="production_date"
              class="form-control form-control-sm"
              value="{{ old('production_date', $batch->production_date?->format('Y-m-d')) }}"
              required
            >
          </div>

          <div class="col-6 col-lg-2">
            <label for="goodQuantity" class="form-label">Good Quantity <span class="text-danger">*</span></label>
            <input
              type="number"
              name="good_quantity"
              id="goodQuantity"
              class="form-control form-control-sm text-end"
              value="{{ old('good_quantity', $compactQuantity($batch->good_quantity ?? 0)) }}"
              min="0"
              step="0.000001"
              required
            >
          </div>
          <div class="col-6 col-lg-2">
            <label for="rejectQuantity" class="form-label">Reject Quantity</label>
            <input
              type="number"
              name="reject_quantity" id="rejectQuantity"
              class="form-control form-control-sm text-end"
              value="{{ old('reject_quantity', $compactQuantity($batch->reject_quantity ?? 0)) }}"
              min="0"
              step="0.000001"
            >
          </div>

          <div class="col-md-6 col-lg-5">
            <label for="inputWarehouse" class="form-label">Raw Material Warehouse <span class="text-danger">*</span></label>
            <select name="input_warehouse_id" id="inputWarehouse" class="form-select form-select-sm js-s2" required>
              <option value="">Select source warehouse</option>
              @foreach ($warehouses as $warehouse)
                <option
                  value="{{ $warehouse->id }}"
                  data-branch-id="{{ $warehouse->branch_id }}"
                  @selected((int) old('input_warehouse_id', $batch->input_warehouse_id) === $warehouse->id)
                >
                  {{ $warehouse->branch_name }} — {{ $warehouse->name }} ({{ $warehouse->code }})
                </option>
              @endforeach
            </select>
          </div>

          <div class="col-md-6 col-lg-5">
            <label for="outputWarehouse" class="form-label">Part Output Warehouse <span class="text-danger">*</span></label>
            <select name="output_warehouse_id" id="outputWarehouse" class="form-select form-select-sm js-s2" required>
              <option value="">Select destination warehouse</option>
              @foreach ($warehouses as $warehouse)
                <option
                  value="{{ $warehouse->id }}"
                  data-branch-id="{{ $warehouse->branch_id }}"
                  @selected((int) old('output_warehouse_id', $batch->output_warehouse_id) === $warehouse->id)
                >
                  {{ $warehouse->branch_name }} — {{ $warehouse->name }} ({{ $warehouse->code }})
                </option>
              @endforeach
            </select>
          </div>

          <div class="col-md-auto col-lg-2 production-entry-recipe-action">
            <button type="button" id="loadBomPlan"
              class="btn btn-outline-primary btn-sm w-100 radius-8 app-action-button production-entry-load-recipe">
              <iconify-icon icon="mdi:reload" aria-hidden="true"></iconify-icon>
              <span>Load Recipe</span>
            </button>
          </div>
        </div>
      </div>
    </div>

    <div class="card mb-24">
      <div class="card-header d-flex align-items-center justify-content-between gap-3 flex-wrap">
        <div>
          <h5 class="card-title mb-0">Actual Raw Material Consumption</h5>
          <p class="text-muted text-sm mb-0">Recipe quantities include expected wastage. Adjust only when actual consumption differs.</p>
        </div>
        <span id="productionPartLabel" class="badge bg-primary-focus text-primary-600 px-12 py-7 radius-6">Select a Recipe</span>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table bordered-table align-middle mb-0 part-production-consumption-table">
            <thead>
              <tr>
                <th>Raw Material</th>
                <th>Production Unit</th>
                <th class="text-end">Actual Qty</th>
                <th class="text-end">Base Qty</th>
                <th class="text-end">Available Stock</th>
              </tr>
            </thead>
            <tbody id="productionConsumptions"></tbody>
          </table>
        </div>
        <div id="emptyProductionConsumptions" class="text-center text-muted py-32">
          <iconify-icon
            icon="mdi:flask-empty-outline"
            class="text-3xl part-production-empty-icon mb-2"
          ></iconify-icon>
          Select an active Recipe and click Load Recipe.
        </div>
      </div>
    </div>

    <div class="card mb-24">
      <div class="card-header d-flex align-items-center justify-content-between gap-2">
        <div>
          <h5 class="card-title mb-0">Recorded Part Production Costs</h5>
          <small class="text-muted">Record labour, electricity or transport per part or as an entry total.</small>
        </div>
        <button type="button" id="addProductionExpense" class="btn btn-outline-primary btn-sm app-action-button">
          <iconify-icon icon="mdi:plus"></iconify-icon>
          <span>Add Cost</span>
        </button>
      </div>
      <div class="card-body">
        <div id="productionExpenseHeader" class="row g-2 fw-semibold text-sm mb-2 production-expense-header">
          <div class="col-lg-3">Category</div>
          <div class="col-lg-2">Cost Basis</div>
          <div class="col-lg-1 text-end">Unit Rate</div>
          <div class="col-lg-1 text-end">Quantity</div>
          <div class="col-lg-2 text-end">Line Total</div>
          <div class="col-lg-2">Note</div>
          <div class="col-lg-1 text-center">Action</div>
        </div>
        <div id="productionExpenses" class="d-grid gap-2"></div>
        <div id="emptyProductionExpenses" class="text-center text-muted py-20">No direct cost added.</div>
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0">Production Note</h5>
      </div>
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-3">
            <label for="productionQcNote" class="form-label">QC Note</label>
            <input
              id="productionQcNote"
              type="text"
              name="qc_note"
              class="form-control form-control-sm"
              value="{{ old('qc_note', $batch->qc_note) }}"
              maxlength="5000"
              placeholder="Reject reason or QC observation"
            >
          </div>
        </div>
      </div>
      <div class="card-footer d-flex flex-wrap align-items-center justify-content-center gap-3">
        <a href="{{ route('production.part-productions.index') }}" class="btn border border-danger-600 text-danger-600 px-40 py-11 radius-8 app-action-button">
          <span>Cancel</span>
        </a>
        <button type="submit" class="btn btn-outline-primary app-action-button">
          <iconify-icon icon="mdi:content-save-outline"></iconify-icon>
          <span>{{ $editing ? 'Update Draft' : 'Save Draft' }}</span>
        </button>
        @perm('production.part-productions.complete', 'edit')
          <button type="submit" name="post" value="1" class="btn btn-primary app-action-button app-primary-action">
            <iconify-icon icon="mdi:check"></iconify-icon>
            <span>Post Production</span>
          </button>
        @endperm
      </div>
    </div>
  </form>
@endsection

@section('script')
@php
  $expenseCategoryOptions = $expenseCategories
      ->map(function ($category) {
          return [
              'id' => $category->id,
              'text' => $category->name.' ('.$category->code.')',
          ];
      })
      ->values();
@endphp
<script>
  const initialConsumptions = @json($initialConsumptions);
  const initialExpenses = @json($initialExpenses);
  const bomPlanUrl = @json(route('production.part-productions.bom-plan', ['partBom' => '__BOM__']));
  const expenseCategories = @json($expenseCategoryOptions);
  let expenseIndex = 0;
  let formIsInitializing = true;

  S2.auto($('#partProductionForm'));

  function escapeHtml(value) {
    return $('<div>').text(value ?? '').html();
  }

  function formatQuantity(value, scale = 6) {
    const number = Number(value || 0);
    return number.toFixed(scale).replace(/\.?0+$/, '') || '0';
  }

  function formatCostInput(value) {
    const decimal = String(value ?? '');
    if (!/^(?:\d+(?:\.\d*)?|\.\d+)$/.test(decimal)) return decimal;

    const [whole, fraction = ''] = decimal.split('.');
    return `${whole || '0'}.${fraction.replace(/0+$/, '').padEnd(3, '0')}`;
  }

  function toggleConsumptionEmptyState() {
    $('#emptyProductionConsumptions').toggle($('#productionConsumptions tr').length === 0);
  }

  function renderConsumptions(lines) {
    const body = $('#productionConsumptions').empty();

    lines.forEach(function(line, index) {
      const available = line.available_quantity === null || line.available_quantity === undefined
        ? 'Refresh Recipe to check'
        : `${formatQuantity(line.available_quantity)} ${escapeHtml(line.base_unit_code || '')}`;
      const shortage = line.available_quantity !== null
        && line.available_quantity !== undefined
        && Number(line.available_quantity) < Number(line.base_quantity || 0);

      body.append(`
        <tr>
          <td>
            <strong>${escapeHtml(line.raw_material_name || `Raw Material #${line.raw_material_id}`)}</strong><br>
            <code>${escapeHtml(line.raw_material_code || '')}</code>
            <input type="hidden" name="consumptions[${index}][raw_material_id]" value="${line.raw_material_id}">
          </td>
          <td>
            ${escapeHtml(line.unit_name || '')} <span class="text-muted">(${escapeHtml(line.unit_code || '')})</span>
            <input type="hidden" name="consumptions[${index}][unit_id]" value="${line.unit_id}">
          </td>
          <td>
            <input
              type="number"
              name="consumptions[${index}][quantity]"
              class="form-control form-control-sm text-end production-consumption-quantity"
              value="${formatQuantity(line.quantity)}"
              min="0.000001"
              step="0.000001"
              aria-label="Actual quantity"
              required
            >
          </td>
          <td class="text-end fw-semibold">${formatQuantity(line.base_quantity)} ${escapeHtml(line.base_unit_code || '')}</td>
          <td class="text-end ${shortage ? 'text-danger fw-semibold' : 'text-success-main'}">${available}</td>
        </tr>
      `);
    });

    toggleConsumptionEmptyState();
  }

  function entryQuantity() {
    return (Number($('#goodQuantity').val() || 0) + Number($('#rejectQuantity').val() || 0)).toFixed(6);
  }

  let defaultsRecipeId = initialConsumptions.length ? String($('#productionBom').val() || '') : '';
  let recipeRequest;
  function loadBomPlan() {
    const bomId = $('#productionBom').val();
    const plannedQuantity = entryQuantity();
    const warehouseId = $('#inputWarehouse').val();

    if (!bomId || !plannedQuantity || Number(plannedQuantity) <= 0) {
      window.Swal
        ? Swal.fire({ icon: 'info', title: 'Select Recipe and quantity', text: 'Choose an active Recipe and enter the output quantity first.' })
        : alert('Choose an active Recipe and enter the output quantity first.');
      return;
    }

    if (recipeRequest) recipeRequest.abort();
    const button = $('#loadBomPlan').prop('disabled', true);

    recipeRequest = $.get(bomPlanUrl.replace('__BOM__', bomId), {
      planned_quantity: plannedQuantity,
      warehouse_id: warehouseId || null,
    }).done(function(response) {
      if ($('#productionBom').val() !== bomId || entryQuantity() !== plannedQuantity) return;
      renderConsumptions(response.consumptions || []);
      if (defaultsRecipeId !== bomId) {
        $('#productionExpenses [data-recipe-default]').remove();
        (response.default_expenses || []).forEach(function(expense) {
          const exists = $('#productionExpenses select[name$="[production_expense_category_id]"]').toArray()
            .some(select => Number(select.value) === expense.production_expense_category_id);
          if (!exists) addExpenseRow(expense).attr('data-recipe-default', '');
        });
        defaultsRecipeId = bomId;
        toggleExpenseEmptyState();
      }
      $('#productionPartLabel').text(`${response.bom.part_name} · ${response.bom.version}`);
    }).fail(function(xhr, status) {
      if (status === 'abort') return;
      const message = xhr.responseJSON?.message || 'The Recipe plan could not be loaded.';
      window.Swal
        ? Swal.fire({ icon: 'error', title: 'Unable to load Recipe', text: message })
        : alert(message);
    }).always(function() {
      button.prop('disabled', false);
    });
  }

  function toggleExpenseEmptyState() {
    const isEmpty = $('#productionExpenses .production-expense-row').length === 0;

    $('#emptyProductionExpenses').toggle(isEmpty);
    $('#productionExpenseHeader').toggle(!isEmpty);
  }

  function addExpenseRow(expense = {}) {
    const index = expenseIndex++;
    const batchAmount = expense.allocation_basis === 'BATCH'
      || (!expense.allocation_basis && Boolean(expense.amount));
    const options = ['<option value="">Select category</option>'];

    expenseCategories.forEach(function(category) {
      const selected = Number(expense.production_expense_category_id) === Number(category.id)
        ? ' selected'
        : '';
      options.push(`<option value="${category.id}"${selected}>${escapeHtml(category.text)}</option>`);
    });

    const row = $(`
      <div class="row g-2 align-items-center production-expense-row">
        <div class="col-lg-3">
          <select
            name="expenses[${index}][production_expense_category_id]"
            class="form-select form-select-sm js-s2"
            aria-label="Category"
          >${options.join('')}</select>
        </div>
        <div class="col-6 col-lg-2">
          <select
            name="expenses[${index}][allocation_basis]"
            class="form-select form-select-sm js-production-expense-basis"
            aria-label="Cost basis"
          >
            <option value="PER_UNIT">Per Part</option>
            <option value="BATCH" ${batchAmount ? 'selected' : ''}>Entry Total</option>
          </select>
        </div>
        <div class="col-6 col-lg-1">
          <input
            type="number"
            name="expenses[${index}][unit_rate]"
            class="form-control form-control-sm text-end js-production-expense-rate"
            value="${escapeHtml(formatCostInput(expense.unit_rate))}"
            min="0.000001"
            step="0.000001"
            placeholder="0.000"
            aria-label="Unit rate per part"
          >
        </div>
        <div class="col-6 col-lg-1">
          <input
            type="number"
            name="expenses[${index}][cost_quantity]"
            class="form-control form-control-sm text-end js-production-expense-quantity"
            value="${escapeHtml(formatCostInput(expense.cost_quantity))}"
            min="0.000001"
            step="0.000001"
            placeholder="0.000"
            aria-label="Cost quantity"
          >
        </div>
        <div class="col-6 col-lg-2">
          <input
            type="number"
            name="expenses[${index}][amount]"
            class="form-control form-control-sm text-end js-production-expense-amount"
            value="${batchAmount ? escapeHtml(formatCostInput(expense.amount)) : ''}"
            min="0.0001"
            step="0.0001"
            placeholder="0.000"
            aria-label="Entry amount"
          >
          <input type="text" class="form-control form-control-sm text-end js-production-expense-total"
            aria-label="Calculated line total" placeholder="0.000" readonly>
        </div>
        <div class="col-10 col-lg-2">
          <input
            type="text"
            name="expenses[${index}][note]"
            class="form-control form-control-sm"
            value="${escapeHtml(expense.note || '')}"
            maxlength="1000"
            placeholder="Optional allocation note"
            aria-label="Cost Note"
          >
        </div>
        <div class="col-2 col-lg-1 text-center">
          <button
            type="button"
            class="btn p-0 w-32-px h-32-px rounded-circle d-inline-flex align-items-center
              justify-content-center bg-danger-focus text-danger-main remove-production-expense"
            title="Remove cost"
          >
            <iconify-icon icon="solar:trash-bin-minimalistic-outline"></iconify-icon>
          </button>
        </div>
      </div>
    `);

    $('#productionExpenses').append(row);
    S2.auto(row);
    updateExpenseRow(row);
    toggleExpenseEmptyState();
    return row;
  }

  function updateExpenseRow(row) {
    const perUnit = row.find('.js-production-expense-basis').val() === 'PER_UNIT';
    const rate = row.find('.js-production-expense-rate');
    const quantity = row.find('.js-production-expense-quantity');
    rate.add(quantity).prop('disabled', !perUnit);
    row.find('.js-production-expense-amount').prop('disabled', perUnit).toggle(!perUnit);

    const total = Number(rate.val()) * Number(quantity.val());
    row.find('.js-production-expense-total')
      .val(perUnit && total > 0 ? total.toFixed(3) : '')
      .toggle(perUnit);
  }

  $('#loadBomPlan').on('click', loadBomPlan);
  $('#productionBom').on('change', function() {
    if ($(this).val() && Number(entryQuantity()) > 0) {
      loadBomPlan();
    }
  });
  $('#goodQuantity, #rejectQuantity').on('input', function() {
    $('#productionExpenses [data-recipe-default]').each(function() {
      const $row = $(this);
      $row.find('.js-production-expense-quantity').val(formatCostInput(entryQuantity()));
      updateExpenseRow($row);
    });
  });
  $('#productionExpenses').on('input change', 'input[name], select', function() {
    $(this).closest('[data-recipe-default]').removeAttr('data-recipe-default');
  });
  $('#inputWarehouse').on('change', function() {
    const branchId = $(this).find(':selected').data('branch-id');
    const output = $('#outputWarehouse');

    output.find('option').each(function() {
      const optionBranchId = $(this).data('branch-id');
      $(this).prop('disabled', optionBranchId && Number(optionBranchId) !== Number(branchId));
    });

    if (output.find(':selected').prop('disabled')) {
      output.val('').trigger('change');
    }

    if (!formIsInitializing && $('#productionConsumptions tr').length > 0) {
      loadBomPlan();
    }
  });
  $('#addProductionExpense').on('click', function() {
    addExpenseRow();
  });
  $('#productionExpenses').on('change', '.js-production-expense-basis', function() {
    updateExpenseRow($(this).closest('.production-expense-row'));
  }).on('input', '.js-production-expense-rate, .js-production-expense-quantity', function() {
    updateExpenseRow($(this).closest('.production-expense-row'));
  }).on('focusout', 'input[type="number"]', function() {
    this.value = formatCostInput(this.value);
  });
  $(document).on('click', '.remove-production-expense', function() {
    $(this).closest('.production-expense-row').remove();
    toggleExpenseEmptyState();
  });

  if (initialConsumptions.length > 0) {
    renderConsumptions(initialConsumptions);
    const selectedBomText = $('#productionBom option:selected').text().trim();
    $('#productionPartLabel').text(selectedBomText || 'Selected Recipe');
  } else {
    toggleConsumptionEmptyState();
  }

  initialExpenses.forEach(addExpenseRow);
  toggleExpenseEmptyState();
  $('#inputWarehouse').trigger('change');
  formIsInitializing = false;
</script>
@endsection
