<section class="card d-none" data-initial-recipe>
  <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-3">
    <h5 class="card-title mb-0">Initial Recipe</h5>
    <label class="part-recipe-toggle d-inline-flex align-items-center gap-2" for="partInitialRecipe">
      <input class="form-check-input" type="checkbox" name="create_initial_recipe" value="1" id="partInitialRecipe"
        aria-controls="partInitialRecipeFields" @checked(old('create_initial_recipe'))>
      <span>Create a Draft Recipe</span>
    </label>
  </div>
  <fieldset id="partInitialRecipeFields" data-recipe-fields class="card-body d-none" disabled>
    <div class="row g-2 mb-12">
      <div class="col-md-4">
        <label for="initialRecipeOutput" class="form-label text-sm">Recipe Output Qty</label>
        <input id="initialRecipeOutput" name="output_quantity" class="form-control form-control-sm" value="{{ old('output_quantity', 1) }}"
          type="number" min="0.000001" step="0.000001" required>
      </div>
      <div class="col-md-4">
        <label for="initialRecipeLabour" class="form-label text-sm">Labour per Output Unit</label>
        <input id="initialRecipeLabour" name="labour_unit_rate" class="form-control form-control-sm"
          type="number" min="0" step="0.000001" value="{{ old('labour_unit_rate') }}">
      </div>
      <div class="col-md-4">
        <label for="initialRecipeElectricity" class="form-label text-sm">Electricity per Output Unit</label>
        <input id="initialRecipeElectricity" name="electricity_unit_rate" class="form-control form-control-sm"
          type="number" min="0" step="0.000001" value="{{ old('electricity_unit_rate') }}">
      </div>
    </div>
    <div class="part-recipe-materials">
      <div class="part-recipe-row part-recipe-head fw-semibold text-sm mb-2" aria-hidden="true">
        <span>Raw Material</span>
        <span>Unit</span>
        <span>Quantity</span>
        <span>Wastage %</span>
      </div>
      <div class="vstack gap-2" data-recipe-lines></div>
    </div>
    <div class="d-flex justify-content-end mt-3">
      <button class="btn btn-outline-primary btn-sm app-action-button" type="button" data-add-recipe-line>
        <iconify-icon icon="mdi:plus" aria-hidden="true"></iconify-icon>
        <span>Add Raw Material</span>
      </button>
    </div>
    <div class="part-recipe-estimate mt-2">
      <label for="initialRecipeWarehouse" class="form-label text-sm">Warehouse for Cost Estimate</label>
      <div class="part-recipe-estimate-controls">
        <div class="part-recipe-estimate-warehouse">
          <select id="initialRecipeWarehouse" class="form-select form-select-sm js-s2" placeholder="Select Warehouse">
            <option value=""></option>
            @foreach ($estimateWarehouses as $warehouse)
              <option value="{{ $warehouse->id }}">{{ $warehouse->name }} ({{ $warehouse->code }})</option>
            @endforeach
          </select>
        </div>
        <button class="btn btn-outline-secondary btn-sm app-action-button" type="button" data-estimate-recipe>
          <iconify-icon icon="mdi:calculator-variant-outline" aria-hidden="true"></iconify-icon>
          <span>Estimate Cost</span>
        </button>
      </div>
    </div>
    <div class="part-recipe-estimate mt-2" role="status">
      <p class="small text-muted mb-0" data-recipe-estimate-message></p>
      <dl class="small mb-0 d-none" data-recipe-estimate-result>
        <div class="d-flex justify-content-between gap-2">
          <dt class="fw-normal">Raw Material Cost / Unit</dt>
          <dd class="mb-0 text-nowrap" data-estimate-material></dd>
        </div>
        <div class="d-flex justify-content-between gap-2">
          <dt class="fw-normal">Estimated Cost / Unit</dt>
          <dd class="mb-0 text-nowrap" data-estimate-unit></dd>
        </div>
        <div class="d-flex justify-content-between gap-2 border-top pt-2 mt-2 fw-semibold">
          <dt>Estimated Recipe Total (<span data-estimate-output></span> output)</dt>
          <dd class="mb-0 text-nowrap" data-estimate-total></dd>
        </div>
      </dl>
    </div>
  </fieldset>
</section>
