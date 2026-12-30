<script>
  const recipeMaterialUrl = @json(route('inventory.parts.recipe-materials'));
  const recipeUnitsUrl = @json(route('inventory.parts.recipe-material-units', ['rawMaterial' => '__MATERIAL__']));
  const recipeEstimateUrl = @json(route('inventory.parts.recipe-estimate'));
  const initialRecipeLines = @json($initialLines);

  function configureInitialRecipe($form, initialLines) {
    const $recipe = $form.find('[data-initial-recipe]');
    if (!$recipe.length) return;

    const $enabled = $recipe.find('[name="create_initial_recipe"]');
    const $fields = $recipe.find('[data-recipe-fields]');
    const $lines = $recipe.find('[data-recipe-lines]');
    const $estimate = $recipe.find('[data-recipe-estimate-result]');
    const $estimateMessage = $recipe.find('[data-recipe-estimate-message]');
    const estimateCurrency = new Intl.NumberFormat('en', {
      minimumFractionDigits: 3,
      maximumFractionDigits: 3,
      useGrouping: false
    });
    let lineIndex = 0;
    let estimateRequest;

    function clearEstimate() {
      if (estimateRequest) estimateRequest.abort();
      $estimate.addClass('d-none');
      $estimateMessage.empty();
    }

    function addLine(saved = {}) {
      const prefix = `lines[${lineIndex++}]`;
      const $line = $(`
        <div class="part-recipe-row">
          <div class="part-recipe-field">
            <select name="${prefix}[raw_material_id]" aria-label="Raw Material"
              class="form-select form-select-sm js-s2-ajax" placeholder="Select Raw Material" required></select>
          </div>
          <div class="part-recipe-field">
            <select name="${prefix}[unit_id]" aria-label="Unit" class="form-select form-select-sm" required>
              <option value="">Select Unit</option>
            </select>
          </div>
          <div class="part-recipe-field">
            <input name="${prefix}[required_quantity]" aria-label="Quantity" class="form-control form-control-sm"
              type="number" min="0.000001" step="0.000001" required>
          </div>
          <div class="part-recipe-field">
            <input name="${prefix}[wastage_percent]" aria-label="Wastage percentage" class="form-control form-control-sm"
              type="number" min="0" max="100" step="0.01" value="0">
          </div>
          <div class="part-recipe-row-action">
            <button type="button" class="btn btn-outline-danger btn-sm app-action-button part-recipe-remove" aria-label="Remove raw material">
              <iconify-icon icon="solar:trash-bin-minimalistic-outline" aria-hidden="true"></iconify-icon>
            </button>
          </div>
          <div class="part-recipe-unit-status small text-danger" data-recipe-unit-status role="status" hidden></div>
        </div>
      `);
      const $material = $line.find('.js-s2-ajax').attr('data-url', recipeMaterialUrl);
      const $unit = $line.find('select').last();
      const $unitStatus = $line.find('[data-recipe-unit-status]');
      let unitRequest;
      $lines.append($line);
      $line.find('[name$="[required_quantity]"]').val(saved.required_quantity ?? '');
      $line.find('[name$="[wastage_percent]"]').val(saved.wastage_percent ?? 0);
      if (saved.material) {
        $material.append(new Option(saved.material.text, saved.material.id, true, true));
      }
      S2.auto($line);

      function loadUnits(selectedUnit) {
        if (unitRequest) unitRequest.abort();
        const materialId = $material.val();
        $unit.empty().append(new Option(materialId ? 'Loading units…' : 'Select Unit', ''));
        $unitStatus.prop('hidden', true);
        if (!materialId) return;

        unitRequest = $.getJSON(recipeUnitsUrl.replace('__MATERIAL__', materialId)).done(function (response) {
          $unit.empty().append(new Option('Select Unit', ''));
          response.units.forEach(unit => $unit.append(new Option(unit.text, unit.id)));
          $unit.val(String(selectedUnit || response.units[0]?.id || ''));
        }).fail(function (xhr, status) {
          if (status === 'abort') return;
          $unit.empty().append(new Option('Select Unit', ''));
          $unitStatus.text('Could not load units. Select the material again to retry.').prop('hidden', false);
        });
      }

      $material.on('change', function () { loadUnits(); });
      if (saved.material) loadUnits(saved.unit_id);
      $line.find('button').on('click', function () {
        if (unitRequest) unitRequest.abort();
        $line.remove();
        clearEstimate();
      });
    }

    function syncRecipe() {
      const eligible = $form.find('[name="procurement_mode"]').val() !== 'BUY' && $form.find('#partActive').prop('checked');
      if (!eligible) $enabled.prop('checked', false);
      const enabled = eligible && $enabled.prop('checked');
      $recipe.toggleClass('d-none', !eligible);
      $fields.toggleClass('d-none', !enabled).prop('disabled', !enabled);
      $form.find('[data-part-save-label]').text(enabled ? 'Save Part & Draft Recipe' : 'Save Part');
      if (enabled && !$lines.children().length) addLine();
    }

    $form.find('[name="procurement_mode"], #partActive').on('change', syncRecipe);
    $enabled.on('change', syncRecipe);
    $fields.on('input change', 'input, select', clearEstimate);
    $recipe.find('[data-add-recipe-line]').on('click', function () {
      clearEstimate();
      addLine();
    });
    $recipe.find('[data-estimate-recipe]').on('click', function () {
      clearEstimate();
      const warehouseId = $recipe.find('#initialRecipeWarehouse').val();
      if (!warehouseId) {
        $estimateMessage.text('Select a warehouse for the estimate.');
        return;
      }
      const data = $fields.find(':input[name]').serializeArray();
      data.push({ name: 'warehouse_id', value: warehouseId });
      $estimateMessage.text('Calculating…');
      estimateRequest = $.post(recipeEstimateUrl, data).done(function (response) {
        if (response.material_unit_cost === null) {
          $estimateMessage.text('Material cost unavailable. One or more materials have no inbound cost in this warehouse.');
          return;
        }
        const output = Number(response.output_quantity).toLocaleString('en', {maximumFractionDigits: 6});
        $estimateMessage.empty();
        $estimate.find('[data-estimate-material]').text(`${estimateCurrency.format(response.material_unit_cost)} BDT`);
        $estimate.find('[data-estimate-unit]').text(`${estimateCurrency.format(response.estimated_unit_cost)} BDT`);
        $estimate.find('[data-estimate-output]').text(output);
        $estimate.find('[data-estimate-total]').text(`${estimateCurrency.format(response.estimated_recipe_total)} BDT`);
        $estimate.removeClass('d-none');
      }).fail(function (xhr, status) {
        if (status !== 'abort') $estimateMessage.text(xhr.responseJSON?.message || 'Unable to estimate recipe cost.');
      });
    });
    initialLines.forEach(addLine);
    syncRecipe();
  }

  const createPartForm = $('#createPartForm');
  S2.auto(createPartForm);
  configureInitialRecipe(createPartForm, initialRecipeLines);
</script>
