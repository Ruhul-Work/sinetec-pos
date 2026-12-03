<div class="modal-header py-16 px-24 border-0">
  <h5 class="modal-title">Manage Product Families</h5>
  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>

<div class="modal-body p-24 pt-0">
  <div class="table-responsive">
    <table class="table bordered-table table-py-8 mb-0">
      <thead>
        <tr>
          <th scope="col">Product Family / Generic Name</th>
          <th scope="col" class="text-center">Linked SKUs</th>
          @if ($canRename)
            <th scope="col" class="text-end">Action</th>
          @endif
        </tr>
      </thead>
      <tbody>
        @forelse ($families as $family)
          <tr>
            <td>{{ $family->name }}</td>
            <td class="text-center">{{ $family->products_count }}</td>
            @if ($canRename)
              <td class="text-end">
                <button type="button" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1 AjaxModal"
                        data-ajax-modal="{{ route('inventory.finished-products.families.editModal', $family) }}"
                        data-onsuccess="FinishedProductsIndex.onSaved">
                  <i class="ri-pencil-line" aria-hidden="true"></i>
                  Rename
                </button>
              </td>
            @endif
          </tr>
        @empty
          <tr>
            <td colspan="{{ $canRename ? 3 : 2 }}"
                class="text-center text-muted">No product families yet.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
