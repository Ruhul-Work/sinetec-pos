<aside class="sidebar">
    <button type="button" class="sidebar-close-btn">
        <iconify-icon icon="radix-icons:cross-2"></iconify-icon>
    </button>

    <div>
        @php
            $logoUrl = $companySetting?->logo
                ? image($companySetting->logo)
                : asset('theme/admin/assets/images/logo1.png');
        @endphp
        <a href="{{ route('backend.dashboard') }}" class="sidebar-logo">
            <img src="{{ $logoUrl }}" alt="site logo" class="light-logo img-fluid">
            <img src="{{ $logoUrl }}" alt="site logo" class="dark-logo">
            <img src="{{ $logoUrl }}" alt="site logo" class="logo-icon">
        </a>
    </div>

    <div class="sidebar-menu-area">
        <ul class="sidebar-menu" id="sidebar-menu">
            <li class="dropdown {{ Route::is('backend.dashboard') ? 'active' : '' }}">
                <a href="javascript:void(0)">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="menu-icon"></iconify-icon>
                    <span>Dashboard</span>
                </a>
                <ul class="sidebar-submenu">
                    <li>
                        <a href="{{ route('backend.dashboard') }}">
                            <i class="ri-circle-fill circle-icon text-warning-main w-auto"></i> Dashboard
                        </a>
                    </li>
                </ul>
            </li>

            @permgroup(['core.users', 'core.permissions', 'core.roles', 'core.firewall'])
                <li class="sidebar-menu-group-title">Administration</li>
                <li
                    class="dropdown {{ Route::is('usermanage.*') || Route::is('rbac.*') || Route::is('security.*') ? 'active' : '' }}">
                    <a href="javascript:void(0)">
                        <iconify-icon icon="flowbite:users-group-outline" class="menu-icon"></iconify-icon>
                        <span>Users & Security</span>
                    </a>
                    <ul class="sidebar-submenu">
                        @perm('usermanage.users.index')
                            <li><a class="{{ Route::is('usermanage.users.*') ? 'active' : '' }}"
                                    href="{{ route('usermanage.users.index') }}"><iconify-icon icon="flowbite:users-outline"
                                        class="menu-icon"></iconify-icon><span>Users</span></a></li>
                        @endperm
                        @perm('rbac.role.index')
                            <li><a class="{{ Route::is('rbac.role.*') ? 'active' : '' }}"
                                    href="{{ route('rbac.role.list') }}"><iconify-icon icon="mdi:shield-account-outline"
                                        class="menu-icon"></iconify-icon><span>Roles</span></a></li>
                        @endperm
                        @perm('rbac.permissions.index')
                            <li><a class="{{ Route::is('rbac.permissions.*') ? 'active' : '' }}"
                                    href="{{ route('rbac.permissions.index') }}"><iconify-icon icon="mdi:lock-check-outline"
                                        class="menu-icon"></iconify-icon><span>Permissions</span></a></li>
                        @endperm
                        @perm('security.firewall.index')
                            <li><a class="{{ Route::is('security.firewall.*') ? 'active' : '' }}"
                                    href="{{ route('security.firewall.index') }}"><iconify-icon icon="mdi:shield-outline"
                                        class="menu-icon"></iconify-icon><span>Firewall</span></a></li>
                        @endperm
                    </ul>
                </li>
            @endpermgroup

            @permgroup(
                [
                    'core.branches',
                    'core.warehouses',
                    'core.company_settings',
                    'core.countries',
                    'core.divisions',
                    'core.districts',
                    'core.upazilas'
                ],
                ['view']
            )
                <li class="sidebar-menu-group-title">Organization</li>
            @endpermgroup

            @permgroup(['core.branches', 'core.warehouses', 'core.company_settings'], ['view'])
                <li
                    class="dropdown {{ Route::is('org.branches.*') || Route::is('inventory.warehouses.*') || Route::is('company_setting.*') ? 'active' : '' }}">
                    <a href="javascript:void(0)">
                        <iconify-icon icon="mdi:office-building-outline" class="menu-icon"></iconify-icon>
                        <span>Company & Locations</span>
                    </a>
                    <ul class="sidebar-submenu">
                        @perm('org.branches.index')
                            <li><a class="{{ Route::is('org.branches.*') ? 'active' : '' }}"
                                    href="{{ route('org.branches.index') }}"><iconify-icon icon="mdi:store-outline"
                                        class="menu-icon"></iconify-icon><span>Branches</span></a></li>
                        @endperm
                        @perm('inventory.warehouses.index')
                            <li><a class="{{ Route::is('inventory.warehouses.*') ? 'active' : '' }}"
                                    href="{{ route('inventory.warehouses.index') }}"><iconify-icon icon="mdi:warehouse"
                                        class="menu-icon"></iconify-icon><span>Warehouses</span></a></li>
                        @endperm
                        @perm('company_setting.index')
                            <li><a class="{{ Route::is('company_setting.*') ? 'active' : '' }}"
                                    href="{{ route('company_setting.index') }}"><iconify-icon icon="mdi:cog-outline"
                                        class="menu-icon"></iconify-icon><span>Company Settings</span></a></li>
                        @endperm
                    </ul>
                </li>
            @endpermgroup

            @permgroup(['core.countries', 'core.divisions', 'core.districts', 'core.upazilas'], ['view'])
                <li
                    class="dropdown {{ Route::is('country.*') || Route::is('division.*') || Route::is('district.*') || Route::is('upazila.*') ? 'active' : '' }}">
                    <a href="javascript:void(0)">
                        <iconify-icon icon="mdi:map-marker-radius-outline" class="menu-icon"></iconify-icon>
                        <span>Address Setup</span>
                    </a>
                    <ul class="sidebar-submenu">
                        @perm('country.countries.index')
                            <li><a class="{{ Route::is('country.*') ? 'active' : '' }}"
                                    href="{{ route('country.countries.index') }}"><span>Countries</span></a></li>
                        @endperm
                        @perm('division.divisions.index')
                            <li><a class="{{ Route::is('division.*') ? 'active' : '' }}"
                                    href="{{ route('division.divisions.index') }}"><span>Divisions</span></a></li>
                        @endperm
                        @perm('district.districts.index')
                            <li><a class="{{ Route::is('district.*') ? 'active' : '' }}"
                                    href="{{ route('district.districts.index') }}"><span>Districts</span></a></li>
                        @endperm
                        @perm('upazila.upazilas.index')
                            <li><a class="{{ Route::is('upazila.*') ? 'active' : '' }}"
                                    href="{{ route('upazila.upazilas.index') }}"><span>Upazilas</span></a></li>
                        @endperm
                    </ul>
                </li>
            @endpermgroup

            @permgroup([
                'core.units',
                'core.brands',
                'core.suppliers',
                'core.customers',
                'core.payment_types',
                'inventory.raw_material_categories',
                'inventory.part_categories',
                'inventory.finished_product_categories',
                'inventory.raw_materials',
                'inventory.parts',
                'inventory.finished_products',
                'inventory.product_attributes',
                'inventory.barcode_labels',
                'inventory.item_units',
                'inventory.raw_material_suppliers',
                'inventory.part_suppliers',
                'inventory.raw_material_reorder_levels',
                'inventory.part_reorder_levels',
                'inventory.finished_product_reorder_levels'
            ])
                <li class="sidebar-menu-group-title">Master Data</li>
                <li
                    class="dropdown {{ Route::is('units.*') || Route::is('brand.brands.*') || Route::is('supplier.*') || Route::is('customer.*') || Route::is('paymentTypes.*') || Route::is('inventory.*-categories.*') || Route::is('inventory.raw-materials.*') || Route::is('inventory.parts.*') || Route::is('inventory.finished-products.*', 'inventory.product-attributes.*') || Route::is('inventory.barcode-labels.*') || Route::is('inventory.item-units.*') || Route::is('inventory.raw-material-suppliers.*') || Route::is('inventory.part-suppliers.*') || Route::is('inventory.*-reorder-levels.*') ? 'active' : '' }}">
                    <a href="javascript:void(0)">
                        <iconify-icon icon="mdi:database-cog-outline" class="menu-icon"></iconify-icon>
                        <span>Master Setup</span>
                    </a>
                    <ul class="sidebar-submenu">
                        @perm('inventory.product-attributes.index')
                            <li>
                                <a class="{{ Route::is('inventory.product-attributes.*') ? 'active' : '' }}"
                                    href="{{ route('inventory.product-attributes.index') }}">
                                    <iconify-icon icon="mdi:tag-multiple-outline" class="menu-icon"></iconify-icon>
                                    <span>Product Attributes</span>
                                </a>
                            </li>
                        @endperm
                        @perm('units.index')
                            <li><a class="{{ Route::is('units.index') || Route::is('units.createModal') || Route::is('units.editModal') ? 'active' : '' }}"
                                    href="{{ route('units.index') }}"><iconify-icon icon="mdi:ruler"
                                        class="menu-icon"></iconify-icon><span>Units</span></a></li>
                        @endperm
                        @perm('units.conversions.index')
                            <li><a class="{{ Route::is('units.conversions.*') ? 'active' : '' }}"
                                    href="{{ route('units.conversions.index') }}"><iconify-icon icon="mdi:swap-horizontal"
                                        class="menu-icon"></iconify-icon><span>Unit Conversions</span></a></li>
                        @endperm
                        @permgroup([
                            'inventory.raw_material_categories',
                            'inventory.part_categories',
                            'inventory.finished_product_categories'
                        ])
                            <li class="dropdown {{ Route::is('inventory.*-categories.*') ? 'active' : '' }}">
                                <a href="javascript:void(0)">
                                    <iconify-icon icon="mdi:shape-plus-outline" class="menu-icon"></iconify-icon>
                                    <span>Categories</span>
                                </a>
                                <ul class="sidebar-submenu">
                                    @perm('inventory.raw-material-categories.index')
                                        <li><a class="{{ Route::is('inventory.raw-material-categories.*') ? 'active' : '' }}"
                                                href="{{ route('inventory.raw-material-categories.index') }}"><i
                                                    class="ri-circle-fill circle-icon text-primary-600 w-auto"></i><span>Raw
                                                    Materials</span></a></li>
                                    @endperm
                                    @perm('inventory.part-categories.index')
                                        <li><a class="{{ Route::is('inventory.part-categories.*') ? 'active' : '' }}"
                                                href="{{ route('inventory.part-categories.index') }}"><i
                                                    class="ri-circle-fill circle-icon text-success-main w-auto"></i><span>Parts</span></a>
                                        </li>
                                    @endperm
                                    @perm('inventory.finished-product-categories.index')
                                        <li><a class="{{ Route::is('inventory.finished-product-categories.*') ? 'active' : '' }}"
                                                href="{{ route('inventory.finished-product-categories.index') }}"><i
                                                    class="ri-circle-fill circle-icon text-warning-main w-auto"></i><span>Finished
                                                    Products</span></a></li>
                                    @endperm
                                </ul>
                            </li>
                        @endpermgroup
                        @permgroup(['inventory.raw_materials', 'inventory.parts', 'inventory.finished_products'])
                            <li
                                class="dropdown {{ Route::is('inventory.raw-materials.*') || Route::is('inventory.parts.*') || Route::is('inventory.finished-products.*') ? 'active' : '' }}">
                                <a href="javascript:void(0)">
                                    <iconify-icon icon="mdi:package-variant" class="menu-icon"></iconify-icon>
                                    <span>Inventory Items</span>
                                </a>
                                <ul class="sidebar-submenu">
                                    @perm('inventory.raw-materials.index')
                                        <li><a class="{{ Route::is('inventory.raw-materials.*') ? 'active' : '' }}"
                                                href="{{ route('inventory.raw-materials.index') }}"><i
                                                    class="ri-circle-fill circle-icon text-primary-600 w-auto"></i><span>Raw
                                                    Materials</span></a></li>
                                    @endperm
                                    @perm('inventory.parts.index')
                                        <li><a class="{{ Route::is('inventory.parts.*') ? 'active' : '' }}"
                                                href="{{ route('inventory.parts.index') }}"><i
                                                    class="ri-circle-fill circle-icon text-success-main w-auto"></i><span>Parts</span></a>
                                        </li>
                                    @endperm
                                    @perm('inventory.finished-products.index')
                                        <li><a class="{{ Route::is('inventory.finished-products.*') ? 'active' : '' }}"
                                                href="{{ route('inventory.finished-products.index') }}"><i
                                                    class="ri-circle-fill circle-icon text-warning-main w-auto"></i><span>Finished
                                                    Products</span></a></li>
                                    @endperm
                                </ul>
                            </li>
                        @endpermgroup
                        @perm('inventory.barcode-labels.index')
                            <li>
                                <a class="{{ Route::is('inventory.barcode-labels.*') ? 'active' : '' }}"
                                    href="{{ route('inventory.barcode-labels.index') }}">
                                    <iconify-icon icon="mdi:barcode-scan" class="menu-icon"></iconify-icon>
                                    <span>Barcode / Labels</span>
                                </a>
                            </li>
                        @endperm
                        @perm('inventory.item-units.index')
                            <li><a class="{{ Route::is('inventory.item-units.*') ? 'active' : '' }}"
                                    href="{{ route('inventory.item-units.index', 'raw-materials') }}"><iconify-icon
                                        icon="mdi:scale-balance" class="menu-icon"></iconify-icon><span>Item Units</span></a>
                            </li>
                        @endperm
                        @permgroup(['inventory.raw_material_suppliers', 'inventory.part_suppliers'])
                            <li
                                class="dropdown {{ Route::is('inventory.raw-material-suppliers.*') || Route::is('inventory.part-suppliers.*') ? 'active' : '' }}">
                                <a href="javascript:void(0)">
                                    <iconify-icon icon="mdi:truck-check-outline" class="menu-icon"></iconify-icon>
                                    <span>Supplier Mappings</span>
                                </a>
                                <ul class="sidebar-submenu">
                                    @perm('inventory.raw-material-suppliers.index')
                                        <li><a class="{{ Route::is('inventory.raw-material-suppliers.*') ? 'active' : '' }}"
                                                href="{{ route('inventory.raw-material-suppliers.index') }}"><i
                                                    class="ri-circle-fill circle-icon text-primary-600 w-auto"></i><span>Raw
                                                    Materials</span></a></li>
                                    @endperm
                                    @perm('inventory.part-suppliers.index')
                                        <li><a class="{{ Route::is('inventory.part-suppliers.*') ? 'active' : '' }}"
                                                href="{{ route('inventory.part-suppliers.index') }}"><i
                                                    class="ri-circle-fill circle-icon text-success-main w-auto"></i><span>Parts</span></a>
                                        </li>
                                    @endperm
                                </ul>
                            </li>
                        @endpermgroup
                        @permgroup([
                            'inventory.raw_material_reorder_levels',
                            'inventory.part_reorder_levels',
                            'inventory.finished_product_reorder_levels'
                        ])
                            <li class="dropdown {{ Route::is('inventory.*-reorder-levels.*') ? 'active' : '' }}">
                                <a href="javascript:void(0)">
                                    <iconify-icon icon="mdi:alert-decagram-outline" class="menu-icon"></iconify-icon>
                                    <span>Reorder Levels</span>
                                </a>
                                <ul class="sidebar-submenu">
                                    @perm('inventory.raw-material-reorder-levels.index')
                                        <li><a class="{{ Route::is('inventory.raw-material-reorder-levels.*') ? 'active' : '' }}"
                                                href="{{ route('inventory.raw-material-reorder-levels.index') }}"><i
                                                    class="ri-circle-fill circle-icon text-primary-600 w-auto"></i><span>Raw
                                                    Materials</span></a></li>
                                    @endperm
                                    @perm('inventory.part-reorder-levels.index')
                                        <li><a class="{{ Route::is('inventory.part-reorder-levels.*') ? 'active' : '' }}"
                                                href="{{ route('inventory.part-reorder-levels.index') }}"><i
                                                    class="ri-circle-fill circle-icon text-success-main w-auto"></i><span>Parts</span></a>
                                        </li>
                                    @endperm
                                    @perm('inventory.finished-product-reorder-levels.index')
                                        <li><a class="{{ Route::is('inventory.finished-product-reorder-levels.*') ? 'active' : '' }}"
                                                href="{{ route('inventory.finished-product-reorder-levels.index') }}"><i
                                                    class="ri-circle-fill circle-icon text-warning-main w-auto"></i><span>Finished
                                                    Products</span></a></li>
                                    @endperm
                                </ul>
                            </li>
                        @endpermgroup
                        @perm('brand.brands.index')
                            <li><a class="{{ Route::is('brand.brands.*') ? 'active' : '' }}"
                                    href="{{ route('brand.brands.index') }}"><iconify-icon icon="mdi:tag-outline"
                                        class="menu-icon"></iconify-icon><span>Brands</span></a></li>
                        @endperm
                        @permgroup(['core.suppliers', 'core.customers'])
                            <li class="dropdown {{ Route::is('supplier.*') || Route::is('customer.*') ? 'active' : '' }}">
                                <a href="javascript:void(0)">
                                    <iconify-icon icon="mdi:account-group-outline" class="menu-icon"></iconify-icon>
                                    <span>Business Contacts</span>
                                </a>
                                <ul class="sidebar-submenu">
                                    @perm('supplier.index')
                                        <li><a class="{{ Route::is('supplier.*') ? 'active' : '' }}"
                                                href="{{ route('supplier.index') }}"><i
                                                    class="ri-circle-fill circle-icon text-primary-600 w-auto"></i><span>Suppliers</span></a>
                                        </li>
                                    @endperm
                                    @perm('customer.index')
                                        <li><a class="{{ Route::is('customer.*') ? 'active' : '' }}"
                                                href="{{ route('customer.index') }}"><i
                                                    class="ri-circle-fill circle-icon text-success-main w-auto"></i><span>Customers</span></a>
                                        </li>
                                    @endperm
                                </ul>
                            </li>
                        @endpermgroup
                        @perm('paymentTypes.index')
                            <li><a class="{{ Route::is('paymentTypes.*') ? 'active' : '' }}"
                                    href="{{ route('paymentTypes.index') }}"><iconify-icon icon="mdi:cash-multiple"
                                        class="menu-icon"></iconify-icon><span>Payment Types</span></a></li>
                        @endperm
                    </ul>
                </li>
            @endpermgroup

            @permgroup(
                [
                    'inventory.opening_stock',
                    'inventory.stock_transfer',
                    'inventory.stock_adjustment',
                    'inventory.stock_ledger',
                    'purchase.orders',
                    'purchase.receipts',
                    'purchase.returns',
                    'purchase.payments',
                    'purchase.supplier_dues',
                    'purchase.price_history'
                ],
                ['view']
            )
                <li class="sidebar-menu-group-title">Inventory</li>
            @endpermgroup


            @permgroup(
                [
                    'purchase.orders',
                    'purchase.receipts',
                    'purchase.returns',
                    'purchase.payments',
                    'purchase.supplier_dues',
                    'purchase.price_history'
                ],
                ['view']
            )
                <li class="dropdown {{ Route::is('purchase.*') ? 'active' : '' }}">
                    <a href="javascript:void(0)">
                        <iconify-icon icon="mdi:cart-arrow-down" class="menu-icon"></iconify-icon>
                        <span>Purchasing</span>
                    </a>
                    <ul class="sidebar-submenu">
                        @perm('purchase.orders.index')
                            <li><a class="{{ Route::is('purchase.orders.*') ? 'active' : '' }}"
                                    href="{{ route('purchase.orders.index') }}"><iconify-icon
                                        icon="mdi:file-document-edit-outline" class="menu-icon"></iconify-icon><span>Purchase
                                        Orders</span></a></li>
                        @endperm
                        @perm('purchase.receipts.index')
                            <li><a class="{{ Route::is('purchase.receipts.*') ? 'active' : '' }}"
                                    href="{{ route('purchase.receipts.index') }}"><iconify-icon
                                        icon="mdi:package-variant-plus" class="menu-icon"></iconify-icon><span>Purchase
                                        Receipts</span></a></li>
                        @endperm
                        @perm('purchase.returns.index')
                            <li><a class="{{ Route::is('purchase.returns.*') ? 'active' : '' }}"
                                    href="{{ route('purchase.returns.index') }}"><iconify-icon
                                        icon="mdi:package-variant-remove" class="menu-icon"></iconify-icon><span>Purchase
                                        Returns</span></a></li>
                        @endperm
                        @perm('purchase.payments.index')
                            <li><a class="{{ Route::is('purchase.payments.*') ? 'active' : '' }}"
                                    href="{{ route('purchase.payments.index') }}"><iconify-icon icon="mdi:cash-check"
                                        class="menu-icon"></iconify-icon><span>Supplier Payments</span></a></li>
                        @endperm
                        @perm('purchase.supplier-dues.index')
                            <li><a class="{{ Route::is('purchase.supplier-dues.*') ? 'active' : '' }}"
                                    href="{{ route('purchase.supplier-dues.index') }}"><iconify-icon
                                        icon="mdi:account-cash-outline" class="menu-icon"></iconify-icon><span>Supplier Due
                                        Summary</span></a></li>
                        @endperm
                        @perm('purchase.price-history.index')
                            <li><a class="{{ Route::is('purchase.price-history.*') ? 'active' : '' }}"
                                    href="{{ route('purchase.price-history.index') }}"><iconify-icon icon="mdi:chart-line"
                                        class="menu-icon"></iconify-icon><span>Purchase Price History</span></a></li>
                        @endperm
                    </ul>
                </li>
            @endpermgroup

            @permgroup(
                ['inventory.opening_stock', 'inventory.stock_transfer', 'inventory.stock_adjustment', 'inventory.stock_ledger'],
                ['view']
            )
                <li
                    class="dropdown {{ Route::is('inventory.opening-stocks.*') || Route::is('inventory.stock-transfers.*') || Route::is('inventory.stock-adjustments.*') || Route::is('inventory.stock-ledger.*') ? 'active' : '' }}">
                    <a href="javascript:void(0)">
                        <iconify-icon icon="tabler:packages" class="menu-icon"></iconify-icon>
                        <span>Stock Operations</span>
                    </a>
                    <ul class="sidebar-submenu">
                        @perm('inventory.opening-stocks.index')
                            <li><a class="{{ Route::is('inventory.opening-stocks.*') ? 'active' : '' }}"
                                    href="{{ route('inventory.opening-stocks.index') }}"><iconify-icon
                                        icon="mdi:package-variant-plus" class="menu-icon"></iconify-icon><span>Opening
                                        Stock</span></a></li>
                        @endperm
                        @perm('inventory.stock-transfers.index')
                            <li><a class="{{ Route::is('inventory.stock-transfers.*') ? 'active' : '' }}"
                                    href="{{ route('inventory.stock-transfers.index') }}"><iconify-icon
                                        icon="mdi:swap-horizontal-bold" class="menu-icon"></iconify-icon><span>Stock
                                        Transfer</span></a></li>
                        @endperm
                        @perm('inventory.stock-adjustments.index')
                            <li><a class="{{ Route::is('inventory.stock-adjustments.*') ? 'active' : '' }}"
                                    href="{{ route('inventory.stock-adjustments.index') }}"><iconify-icon
                                        icon="mdi:clipboard-edit-outline" class="menu-icon"></iconify-icon><span>Stock
                                        Adjustment</span></a></li>
                        @endperm
                        @perm('inventory.stock-ledger.index')
                            <li><a class="{{ Route::is('inventory.stock-ledger.*') ? 'active' : '' }}"
                                    href="{{ route('inventory.stock-ledger.index') }}"><iconify-icon
                                        icon="mdi:book-open-page-variant-outline" class="menu-icon"></iconify-icon><span>Stock
                                        Ledger</span></a></li>
                        @endperm
                    </ul>
                </li>
            @endpermgroup



            @permgroup([
                'sales.pos',
                'sales.wholesale',
                'sales.customer_receivables',
                'sales.returns',
                'sales.reconciliation'
            ])
                <li class="sidebar-menu-group-title">Sales</li>
                <li class="dropdown {{ Route::is('sales.*') ? 'active' : '' }}">
                    <a href="javascript:void(0)">
                        <iconify-icon icon="mdi:point-of-sale" class="menu-icon"></iconify-icon>
                        <span>Sales Management</span>
                    </a>
                    <ul class="sidebar-submenu">
                        @perm('sales.pos.index')
                            <li>
                                <a class="{{ Route::is('sales.pos.*') ? 'active' : '' }}"
                                    href="{{ route('sales.pos.index') }}">
                                    <iconify-icon icon="mdi:cash-register" class="menu-icon"></iconify-icon>
                                    <span>POS Sales</span>
                                </a>
                            </li>
                        @endperm
                        @perm('sales.wholesale.index')
                            <li>
                                <a class="{{ Route::is('sales.wholesale.*') ? 'active' : '' }}"
                                    href="{{ route('sales.wholesale.index') }}">
                                    <iconify-icon icon="mdi:storefront-outline" class="menu-icon"></iconify-icon>
                                    <span>Wholesale Sales</span>
                                </a>
                            </li>
                        @endperm
                        @perm('sales.customer-receivables.index')
                            <li>
                                <a class="{{ Route::is('sales.customer-receivables.*') ? 'active' : '' }}"
                                    href="{{ route('sales.customer-receivables.index') }}">
                                    <iconify-icon icon="mdi:account-cash-outline" class="menu-icon"></iconify-icon>
                                    <span>Customer Receivables</span>
                                </a>
                            </li>
                        @endperm
                        @perm('sales.returns.index')
                            <li>
                                <a class="{{ Route::is('sales.returns.*') ? 'active' : '' }}"
                                    href="{{ route('sales.returns.index') }}">
                                    <iconify-icon icon="mdi:keyboard-return" class="menu-icon"></iconify-icon>
                                    <span>Sales Returns</span>
                                </a>
                            </li>
                        @endperm
                        @perm('sales.reconciliation.index')
                            <li>
                                <a class="{{ Route::is('sales.reconciliation.*') ? 'active' : '' }}"
                                    href="{{ route('sales.reconciliation.index') }}">
                                    <iconify-icon icon="mdi:clipboard-check-outline" class="menu-icon"></iconify-icon>
                                    <span>Sales Reconciliation</span>
                                </a>
                            </li>
                        @endperm
                    </ul>
                </li>
            @endpermgroup

            @permgroup(
                [
                    'production.part_boms',
                    'production.product_boms',
                    'production.expense_categories',
                    'production.part_productions',
                    'production.product_assemblies'
                ],
                ['view']
            )
                <li class="sidebar-menu-group-title">Production</li>
                <li
                    class="dropdown {{ Route::is('production.part-boms.*') || Route::is('production.product-boms.*') || Route::is('production.expense-categories.*') || Route::is('production.part-productions.*') || Route::is('production.product-assemblies.*') ? 'active' : '' }}">
                    <a href="javascript:void(0)">
                        <iconify-icon icon="mdi:factory" class="menu-icon"></iconify-icon>
                        <span>Production Management</span>
                    </a>
                    <ul class="sidebar-submenu">
                        @perm('production.part-boms.index')
                            <li><a class="{{ Route::is('production.part-boms.*') ? 'active' : '' }}"
                                    href="{{ route('production.part-boms.index') }}"><iconify-icon
                                        icon="mdi:format-list-bulleted-type" class="menu-icon"></iconify-icon><span>Part
                                        Recipe</span></a></li>
                        @endperm
                        @perm('production.product-boms.index')
                            <li><a class="{{ Route::is('production.product-boms.*') ? 'active' : '' }}"
                                    href="{{ route('production.product-boms.index') }}"><iconify-icon
                                        icon="mdi:clipboard-list-outline" class="menu-icon"></iconify-icon><span>Finished
                                        Product Recipe</span></a></li>
                        @endperm
                        @perm('production.expense-categories.index')
                            <li><a class="{{ Route::is('production.expense-categories.*') ? 'active' : '' }}"
                                    href="{{ route('production.expense-categories.index') }}"><iconify-icon
                                        icon="mdi:cash-multiple" class="menu-icon"></iconify-icon><span>Production Cost
                                        Categories</span></a></li>
                        @endperm
                        @perm('production.part-productions.index')
                            <li><a class="{{ Route::is('production.part-productions.*') ? 'active' : '' }}"
                                    href="{{ route('production.part-productions.index') }}"><iconify-icon icon="mdi:factory"
                                        class="menu-icon"></iconify-icon><span>Part Production</span></a></li>
                        @endperm
                        @perm('production.product-assemblies.index')
                            <li><a class="{{ Route::is('production.product-assemblies.*') ? 'active' : '' }}"
                                    href="{{ route('production.product-assemblies.index') }}"><iconify-icon
                                        icon="mdi:package-variant-closed-check" class="menu-icon"></iconify-icon><span>Final
                                        Product Assembly</span></a></li>
                        @endperm
                    </ul>
                </li>
            @endpermgroup

            @permgroup(
                ['planning.demand_plans', 'planning.material_requirement_plans', 'planning.low_stock', 'reporting.dashboard'],
                ['view']
            )
                <li class="sidebar-menu-group-title">Planning &amp; Reporting</li>
            @endpermgroup

            @permgroup(['planning.demand_plans', 'planning.material_requirement_plans', 'planning.low_stock'], ['view'])
                <li class="dropdown {{ Route::is('planning.*') ? 'active' : '' }}">
                    <a href="javascript:void(0)">
                        <iconify-icon icon="mdi:chart-timeline-variant-shimmer" class="menu-icon"></iconify-icon>
                        <span>Supply Planning</span>
                    </a>
                    <ul class="sidebar-submenu">
                        @perm('planning.demand-plans.index')
                            <li>
                                <a class="{{ Route::is('planning.demand-plans.*') ? 'active' : '' }}"
                                    href="{{ route('planning.demand-plans.index') }}">
                                    <iconify-icon icon="mdi:bullseye-arrow" class="menu-icon"></iconify-icon>
                                    <span>Demand Plans</span>
                                </a>
                            </li>
                        @endperm
                        @perm('planning.material-requirement-plans.index')
                            <li>
                                <a class="{{ Route::is('planning.material-requirement-plans.*') ? 'active' : '' }}"
                                    href="{{ route('planning.material-requirement-plans.index') }}">
                                    <iconify-icon icon="mdi:clipboard-list-outline" class="menu-icon"></iconify-icon>
                                    <span>Material Requirements</span>
                                </a>
                            </li>
                        @endperm
                        @perm('planning.low-stock.index')
                            <li>
                                <a class="{{ Route::is('planning.low-stock.*') ? 'active' : '' }}"
                                    href="{{ route('planning.low-stock.index') }}">
                                    <iconify-icon icon="mdi:alert-decagram-outline" class="menu-icon"></iconify-icon>
                                    <span>Low-Stock Alerts</span>
                                </a>
                            </li>
                        @endperm
                    </ul>
                </li>
            @endpermgroup

            @perm('reporting.dashboard.index')
                <li class="{{ Route::is('reporting.*') ? 'active' : '' }}">
                    <a href="{{ route('reporting.dashboard.index') }}">
                        <iconify-icon icon="mdi:chart-box-outline" class="menu-icon"></iconify-icon>
                        <span>Reporting</span>
                    </a>
                </li>
            @endperm

            @permgroup([
                'core.fiscal_years',
                'core.account_types',
                'core.accounts',
                'core.branch_accounts',
                'finance.account_mappings',
                'finance.opening_balances',
                'finance.cash_bank_book',
                'finance.cash_bank_transfers',
                'finance.expense_categories',
                'finance.expenses',
                'finance.capital_investments',
                'finance.capital_withdrawals',
                'finance.loan_receipts',
                'finance.loan_repayments',
                'finance.fiscal_year_closings',
                'finance.journals',
                'finance.account_ledger',
                'finance.trial_balance'
            ])
                <li class="sidebar-menu-group-title">Finance</li>
                <li
                    class="dropdown {{ Route::is('fiscal-years.*') || Route::is('account-types.*') || Route::is('accounts.*') || Route::is('branch-accounts.*') || Route::is('finance.account-mappings.*') || Route::is('finance.opening-balances.*') || Route::is('finance.cash-bank-book.*') || Route::is('finance.cash-bank-transfers.*') || Route::is('finance.expense-categories.*') || Route::is('finance.expenses.*') || Route::is('finance.capital-investments.*') || Route::is('finance.capital-withdrawals.*') || Route::is('finance.loan-receipts.*') || Route::is('finance.loan-repayments.*') || Route::is('finance.fiscal-year-closings.*') || Route::is('finance.journals.*') || Route::is('finance.account-ledger.*') || Route::is('finance.trial-balance.*') ? 'active' : '' }}">
                    <a href="javascript:void(0)">
                        <iconify-icon icon="mdi:bank-outline" class="menu-icon"></iconify-icon>
                        <span>Finance Management</span>
                    </a>
                    <ul class="sidebar-submenu">
                        @perm('fiscal-years.index')
                            <li><a class="{{ Route::is('fiscal-years.*') ? 'active' : '' }}"
                                    href="{{ route('fiscal-years.index') }}"><iconify-icon icon="mdi:calendar-clock"
                                        class="menu-icon"></iconify-icon><span>Fiscal Years</span></a></li>
                        @endperm
                        @perm('account-types.index')
                            <li><a class="{{ Route::is('account-types.*') ? 'active' : '' }}"
                                    href="{{ route('account-types.index') }}"><iconify-icon icon="mdi:shape-outline"
                                        class="menu-icon"></iconify-icon><span>Account Types</span></a></li>
                        @endperm
                        @perm('accounts.index')
                            <li><a class="{{ Route::is('accounts.*') ? 'active' : '' }}"
                                    href="{{ route('accounts.index') }}"><iconify-icon icon="mdi:format-list-bulleted"
                                        class="menu-icon"></iconify-icon><span>Accounts</span></a></li>
                        @endperm
                        @perm('branch-accounts.index')
                            <li><a class="{{ Route::is('branch-accounts.*') ? 'active' : '' }}"
                                    href="{{ route('branch-accounts.index') }}"><iconify-icon icon="mdi:source-branch"
                                        class="menu-icon"></iconify-icon><span>Branch Accounts</span></a></li>
                        @endperm
                        @perm('finance.account-mappings.index')
                            <li><a class="{{ Route::is('finance.account-mappings.*') ? 'active' : '' }}"
                                    href="{{ route('finance.account-mappings.index') }}"><iconify-icon
                                        icon="mdi:shape-outline" class="menu-icon"></iconify-icon><span>Account
                                        Mapping</span></a></li>
                        @endperm
                        @perm('finance.opening-balances.index')
                            <li><a class="{{ Route::is('finance.opening-balances.*') ? 'active' : '' }}"
                                    href="{{ route('finance.opening-balances.index') }}"><iconify-icon
                                        icon="mdi:book-arrow-right-outline" class="menu-icon"></iconify-icon><span>Opening
                                        Balance</span></a></li>
                        @endperm
                        @perm('finance.cash-bank-book.index')
                            <li><a class="{{ Route::is('finance.cash-bank-book.*') ? 'active' : '' }}"
                                    href="{{ route('finance.cash-bank-book.index') }}"><iconify-icon
                                        icon="mdi:bank-transfer" class="menu-icon"></iconify-icon><span>Cash / Bank
                                        Book</span></a></li>
                        @endperm
                        @perm('finance.cash-bank-transfers.index')
                            <li><a class="{{ Route::is('finance.cash-bank-transfers.*') ? 'active' : '' }}"
                                    href="{{ route('finance.cash-bank-transfers.index') }}"><iconify-icon
                                        icon="mdi:bank-transfer" class="menu-icon"></iconify-icon><span>Cash / Bank
                                        Transfer</span></a></li>
                        @endperm
                        @perm('finance.expenses.index')
                            <li><a class="{{ Route::is('finance.expenses.*') ? 'active' : '' }}"
                                    href="{{ route('finance.expenses.index') }}"><iconify-icon
                                        icon="mdi:receipt-text-minus-outline" class="menu-icon"></iconify-icon><span>Expense
                                        Payments</span></a></li>
                        @endperm
                        @perm('finance.expense-categories.index')
                            <li><a class="{{ Route::is('finance.expense-categories.*') ? 'active' : '' }}"
                                    href="{{ route('finance.expense-categories.index') }}"><iconify-icon
                                        icon="mdi:shape-plus-outline" class="menu-icon"></iconify-icon><span>General Expense
                                        Categories</span></a></li>
                        @endperm
                        @perm('finance.capital-investments.index')
                            <li><a class="{{ Route::is('finance.capital-investments.*') ? 'active' : '' }}"
                                    href="{{ route('finance.capital-investments.index') }}"><iconify-icon
                                        icon="mdi:cash-plus" class="menu-icon"></iconify-icon><span>Capital
                                        Investments</span></a></li>
                        @endperm
                        @perm('finance.capital-withdrawals.index')
                            <li><a class="{{ Route::is('finance.capital-withdrawals.*') ? 'active' : '' }}"
                                    href="{{ route('finance.capital-withdrawals.index') }}"><iconify-icon
                                        icon="mdi:cash-minus" class="menu-icon"></iconify-icon><span>Capital
                                        Withdrawals</span></a></li>
                        @endperm
                        @perm('finance.loan-receipts.index')
                            <li><a class="{{ Route::is('finance.loan-receipts.*') ? 'active' : '' }}"
                                    href="{{ route('finance.loan-receipts.index') }}"><iconify-icon
                                        icon="mdi:hand-coin-outline" class="menu-icon"></iconify-icon><span>Owner / Partner
                                        Loans</span></a></li>
                        @endperm
                        @perm('finance.loan-repayments.index')
                            <li><a class="{{ Route::is('finance.loan-repayments.*') ? 'active' : '' }}"
                                    href="{{ route('finance.loan-repayments.index') }}"><iconify-icon icon="mdi:cash-refund"
                                        class="menu-icon"></iconify-icon><span>Loan Repayments</span></a></li>
                        @endperm
                        @perm('finance.fiscal-year-closings.index')
                            <li><a class="{{ Route::is('finance.fiscal-year-closings.*') ? 'active' : '' }}"
                                    href="{{ route('finance.fiscal-year-closings.index') }}"><iconify-icon
                                        icon="mdi:calendar-check-outline" class="menu-icon"></iconify-icon><span>Fiscal Year
                                        Closing</span></a></li>
                        @endperm
                        @perm('finance.journals.index')
                            <li><a class="{{ Route::is('finance.journals.*') ? 'active' : '' }}"
                                    href="{{ route('finance.journals.index') }}"><iconify-icon icon="mdi:notebook-outline"
                                        class="menu-icon"></iconify-icon><span>Journal Entries</span></a></li>
                        @endperm
                        @perm('finance.account-ledger.index')
                            <li><a class="{{ Route::is('finance.account-ledger.*') ? 'active' : '' }}"
                                    href="{{ route('finance.account-ledger.index') }}"><iconify-icon
                                        icon="mdi:book-open-page-variant-outline"
                                        class="menu-icon"></iconify-icon><span>Account Ledger</span></a></li>
                        @endperm
                        @perm('finance.trial-balance.index')
                            <li><a class="{{ Route::is('finance.trial-balance.*') ? 'active' : '' }}"
                                    href="{{ route('finance.trial-balance.index') }}"><iconify-icon icon="mdi:scale-balance"
                                        class="menu-icon"></iconify-icon><span>Trial Balance</span></a></li>
                        @endperm
                    </ul>
                </li>
            @endpermgroup

        </ul>
    </div>
</aside>
