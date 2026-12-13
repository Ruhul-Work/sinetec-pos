<div class="modal-header py-16 px-24 border-0">
  <h5 class="modal-title">{{ $attribute->exists ? 'Rename' : 'Add' }} {{ $label }}</h5>
  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>

<div class="modal-body p-24">
  @php
    $action = $attribute->exists
        ? route('inventory.product-attributes.update', $attribute)
        : route('inventory.product-attributes.store', $attribute->kind);
  @endphp
  <form action="{{ $action }}" method="post" data-ajax="true">
    @csrf
    @if ($attribute->exists)
      @method('PUT')
    @endif
    <label for="productAttributeName" class="form-label">{{ $label }} Name</label>
    <input id="productAttributeName" name="name" class="form-control radius-8" value="{{ $attribute->name }}" maxlength="120" required>
    <div class="invalid-feedback d-block name-error" style="display:none"></div>
    <div class="d-flex justify-content-end gap-2 mt-16">
      <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
      <button type="submit" class="btn btn-primary">Save</button>
    </div>
  </form>
</div>
