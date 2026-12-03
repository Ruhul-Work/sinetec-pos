<div class="modal-header py-16 px-24 border-0">
  <h5 class="modal-title">{{ $family ? 'Rename Product Family' : 'Add Product Family' }}</h5>
  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>

<div class="modal-body p-24">
  <form action="{{ $family ? route('inventory.finished-products.families.update', $family) : route('inventory.finished-products.families.store') }}"
        method="post" data-ajax="true">
    @csrf
    @if ($family)
      @method('PUT')
    @endif
    <div class="mb-16">
      <label for="productFamilyName" class="form-label">Product Family / Generic Name <span class="text-danger">*</span></label>
      <input id="productFamilyName" name="name" type="text" class="form-control radius-8"
             maxlength="160" value="{{ $family?->name ?? '' }}" placeholder="e.g. Holder" required>
      <div class="invalid-feedback d-block name-error" style="display:none"></div>
    </div>
    <div class="d-flex justify-content-end gap-2">
      <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
      <button type="submit" class="btn btn-primary">Save Family</button>
    </div>
  </form>
</div>
