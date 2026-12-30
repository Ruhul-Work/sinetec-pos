@extends('backend.layouts.master')

@section('meta')
  <title>Add Part</title>
@endsection

@section('content')
  <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
    <div>
      <h6 class="fw-semibold mb-0">Add Part</h6>
      <p class="text-muted m-0">Set up a purchasable or manufactured part.</p>
    </div>
    <a href="{{ route('inventory.parts.index') }}" class="btn btn-outline-secondary btn-sm app-action-button">
      <iconify-icon icon="mdi:arrow-left" aria-hidden="true"></iconify-icon>
      <span>Back to Parts</span>
    </a>
  </div>

  @if ($errors->any())
    <div class="alert alert-danger" role="alert">
      <ul class="mb-0">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form id="createPartForm" class="part-create-form" method="post" action="{{ route('inventory.parts.store') }}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="form_context" value="page">
    <section class="card mb-24">
      <div class="card-header">
        <h5 class="card-title mb-0">Part Details</h5>
      </div>
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-6">
            <label for="newPartName" class="form-label">Part Name <span class="text-danger">*</span></label>
            <input id="newPartName" name="name" class="form-control form-control-sm" value="{{ old('name') }}" maxlength="200" required>
          </div>
          <div class="col-md-3">
            <label for="newPartCode" class="form-label">Part Code <span class="text-danger">*</span></label>
            <input id="newPartCode" name="part_code" class="form-control form-control-sm text-uppercase" value="{{ old('part_code') }}"
              maxlength="80" placeholder="e.g. PT-PCB-001" required>
          </div>
          <div class="col-md-3">
            <label for="newPartBarcode" class="form-label">Barcode</label>
            <input id="newPartBarcode" name="barcode" class="form-control form-control-sm" value="{{ old('barcode') }}" maxlength="100">
          </div>
          <div class="col-md-4">
            <div class="part-create-label">
              <label for="newPartCategory" class="form-label mb-0">Category <span class="text-danger">*</span></label>
            </div>
            <select id="newPartCategory" name="part_category_id" class="form-select form-select-sm js-s2" placeholder="Select Category" required>
              <option value=""></option>
              @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('part_category_id') === (string) $category->id)>
                  {{ $category->name }} ({{ $category->code }})
                </option>
              @endforeach
            </select>
          </div>
          <div class="col-md-4">
            <div class="part-create-label">
              <label for="newPartProcurement" class="form-label mb-0">Procurement Mode <span class="text-danger">*</span></label>
              <x-backend.field-note label="Procurement mode information">
                Make means produced internally. Buy means purchased. Both allows either source.
              </x-backend.field-note>
            </div>
            <select id="newPartProcurement" name="procurement_mode" class="form-select form-select-sm js-s2" required>
              @foreach ($procurementModes as $mode)
                <option value="{{ $mode }}" @selected(old('procurement_mode', 'BUY') === $mode)>{{ ucfirst(strtolower($mode)) }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-4">
            <div class="part-create-label">
              <label for="newPartUnit" class="form-label mb-0">Base Unit <span class="text-danger">*</span></label>
            </div>
            <select id="newPartUnit" name="base_unit_id" class="form-select form-select-sm js-s2" placeholder="Select Base Unit" required>
              <option value=""></option>
              @foreach ($units as $unit)
                <option value="{{ $unit->id }}" @selected((string) old('base_unit_id') === (string) $unit->id)>
                  {{ $unit->name }} ({{ $unit->code }})
                </option>
              @endforeach
            </select>
          </div>
          <div class="col-md-4">
            <label for="newPartBrand" class="form-label">Brand</label>
            <select id="newPartBrand" name="brand_id" class="form-select form-select-sm js-s2" placeholder="Select Brand">
              <option value=""></option>
              @foreach ($brands as $brand)
                <option value="{{ $brand->id }}" @selected((string) old('brand_id') === (string) $brand->id)>{{ $brand->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-4">
            <label for="newPartColor" class="form-label">Color</label>
            <select id="newPartColor" name="color_id" class="form-select form-select-sm js-s2" placeholder="Select Color">
              <option value=""></option>
              @foreach ($colors as $color)
                <option value="{{ $color->id }}" @selected((string) old('color_id') === (string) $color->id)>{{ $color->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-4 d-flex align-items-end">
            <div class="form-switch switch-success d-flex align-items-center gap-2 part-create-active">
              <input type="hidden" name="is_active" value="0">
              <input id="partActive" type="checkbox" name="is_active" value="1" class="form-check-input"
                @checked(old('is_active', true))>
              <label for="partActive" class="form-check-label">Active</label>
            </div>
          </div>
          <div class="col-md-4">
            <label for="newPartSpecification" class="form-label">Specification</label>
            <textarea id="newPartSpecification" name="specification" class="form-control form-control-sm" rows="2"
              placeholder="Size, voltage, rating or other specification">{{ old('specification') }}</textarea>
          </div>
          <div class="col-md-4">
            <label for="newPartDescription" class="form-label">Description</label>
            <textarea id="newPartDescription" name="description" class="form-control form-control-sm" rows="2">{{ old('description') }}</textarea>
          </div>
          <div class="col-md-4">
            <label for="newPartImage" class="form-label">Image</label>
            <input id="newPartImage" type="file" name="image" class="form-control form-control-sm js-image-picker"
              accept="image/jpeg,image/png" data-max-size-kb="2048">
          </div>
        </div>
      </div>
    </section>

    @perm('production.part-boms.store', 'add')
      @include('backend.modules.part.initial_recipe')
    @endperm

    <div class="d-flex flex-wrap justify-content-end gap-2 mt-24">
      <a href="{{ route('inventory.parts.index') }}" class="btn btn-outline-secondary btn-sm app-action-button">Cancel</a>
      <button type="submit" class="btn btn-primary btn-sm app-action-button app-primary-action" data-part-save>
        <iconify-icon icon="mdi:content-save-outline" aria-hidden="true"></iconify-icon>
        <span data-part-save-label>Save Part</span>
      </button>
    </div>
  </form>
@endsection

@section('script')
  @include('backend.modules.part.create_script')
@endsection
