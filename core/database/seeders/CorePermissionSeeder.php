<?php

namespace Database\Seeders;

use App\Models\backend\Permission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

class CorePermissionSeeder extends Seeder
{
    public function run(?string $permissionKey = null): void
    {
        $catalogue = [
            ['key' => 'core.users', 'name' => 'Users', 'module' => 'Access', 'prefixes' => ['usermanage.']],
            ['key' => 'core.permissions', 'name' => 'Permissions', 'module' => 'Access', 'prefixes' => ['rbac.permissions.']],
            ['key' => 'core.roles', 'name' => 'Roles', 'module' => 'Access', 'prefixes' => ['rbac.role.']],
            ['key' => 'core.firewall', 'name' => 'Firewall', 'module' => 'Security', 'prefixes' => ['security.firewall.']],
            ['key' => 'core.branches', 'name' => 'Branches', 'module' => 'Organisation', 'prefixes' => ['org.branch.', 'org.branches.']],
            ['key' => 'core.countries', 'name' => 'Countries', 'module' => 'Location', 'prefixes' => ['country.countries.']],
            ['key' => 'core.divisions', 'name' => 'Divisions', 'module' => 'Location', 'prefixes' => ['division.divisions.']],
            ['key' => 'core.districts', 'name' => 'Districts', 'module' => 'Location', 'prefixes' => ['district.districts.']],
            ['key' => 'core.upazilas', 'name' => 'Upazilas', 'module' => 'Location', 'prefixes' => ['upazila.upazilas.']],
            ['key' => 'core.brands', 'name' => 'Brands', 'module' => 'Master Data', 'prefixes' => ['brand.brands.']],
            ['key' => 'core.units', 'name' => 'Units', 'module' => 'Master Data', 'prefixes' => ['units.']],
            ['key' => 'inventory.raw_material_categories', 'name' => 'Raw Material Categories', 'module' => 'Inventory Setup', 'prefixes' => ['inventory.raw-material-categories.']],
            ['key' => 'inventory.part_categories', 'name' => 'Part Categories', 'module' => 'Inventory Setup', 'prefixes' => ['inventory.part-categories.']],
            ['key' => 'inventory.finished_product_categories', 'name' => 'Finished Product Categories', 'module' => 'Inventory Setup', 'prefixes' => ['inventory.finished-product-categories.']],
            ['key' => 'inventory.raw_materials', 'name' => 'Raw Materials', 'module' => 'Inventory', 'prefixes' => ['inventory.raw-materials.']],
            ['key' => 'inventory.parts', 'name' => 'Parts', 'module' => 'Inventory', 'prefixes' => ['inventory.parts.']],
            ['key' => 'inventory.finished_products', 'name' => 'Finished Products', 'module' => 'Inventory', 'prefixes' => ['inventory.finished-products.']],
            ['key' => 'inventory.product_attributes', 'name' => 'Product Attributes', 'module' => 'Inventory Setup', 'prefixes' => ['inventory.product-attributes.']],
            ['key' => 'inventory.barcode_labels', 'name' => 'Barcode / Labels', 'module' => 'Inventory', 'prefixes' => ['inventory.barcode-labels.']],
            ['key' => 'inventory.item_units', 'name' => 'Item Units', 'module' => 'Inventory Setup', 'prefixes' => ['inventory.item-units.']],
            ['key' => 'inventory.raw_material_suppliers', 'name' => 'Raw Material Suppliers', 'module' => 'Inventory Setup', 'prefixes' => ['inventory.raw-material-suppliers.']],
            ['key' => 'inventory.part_suppliers', 'name' => 'Part Suppliers', 'module' => 'Inventory Setup', 'prefixes' => ['inventory.part-suppliers.']],
            ['key' => 'inventory.raw_material_reorder_levels', 'name' => 'Raw Material Reorder Levels', 'module' => 'Inventory Setup', 'prefixes' => ['inventory.raw-material-reorder-levels.']],
            ['key' => 'inventory.part_reorder_levels', 'name' => 'Part Reorder Levels', 'module' => 'Inventory Setup', 'prefixes' => ['inventory.part-reorder-levels.']],
            ['key' => 'inventory.finished_product_reorder_levels', 'name' => 'Finished Product Reorder Levels', 'module' => 'Inventory Setup', 'prefixes' => ['inventory.finished-product-reorder-levels.']],
            ['key' => 'inventory.opening_stock', 'name' => 'Opening Stock', 'module' => 'Inventory Operations', 'prefixes' => ['inventory.opening-stocks.']],
            ['key' => 'inventory.stock_transfer', 'name' => 'Stock Transfer', 'module' => 'Inventory Operations', 'prefixes' => ['inventory.stock-transfers.']],
            ['key' => 'inventory.stock_adjustment', 'name' => 'Stock Adjustment', 'module' => 'Inventory Operations', 'prefixes' => ['inventory.stock-adjustments.']],
            ['key' => 'inventory.stock_ledger', 'name' => 'Stock Ledger', 'module' => 'Inventory Operations', 'prefixes' => ['inventory.stock-ledger.']],
            ['key' => 'production.part_boms', 'name' => 'Part BOM / Recipe', 'module' => 'Production', 'prefixes' => ['production.part-boms.']],
            ['key' => 'production.product_boms', 'name' => 'Finished Product BOM / Recipe', 'module' => 'Production', 'prefixes' => ['production.product-boms.']],
            ['key' => 'production.expense_categories', 'name' => 'Production Cost Categories', 'module' => 'Production', 'prefixes' => ['production.expense-categories.']],
            ['key' => 'production.part_productions', 'name' => 'Internal Part Production', 'module' => 'Production', 'prefixes' => ['production.part-productions.']],
            ['key' => 'production.product_assemblies', 'name' => 'Final Product Assembly', 'module' => 'Production', 'prefixes' => ['production.product-assemblies.']],
            ['key' => 'sales.pos', 'name' => 'POS Sales', 'module' => 'Sales', 'prefixes' => ['sales.pos.']],
            ['key' => 'sales.wholesale', 'name' => 'Wholesale Sales', 'module' => 'Sales', 'prefixes' => ['sales.wholesale.']],
            ['key' => 'sales.customer_receivables', 'name' => 'Customer Receivables', 'module' => 'Sales', 'prefixes' => ['sales.customer-receivables.']],
            ['key' => 'sales.returns', 'name' => 'Sales Returns', 'module' => 'Sales', 'prefixes' => ['sales.returns.']],
            ['key' => 'sales.reconciliation', 'name' => 'Sales/Return Reconciliation', 'module' => 'Sales', 'prefixes' => ['sales.reconciliation.']],
            ['key' => 'reporting.dashboard', 'name' => 'Reporting Dashboard', 'module' => 'Reporting', 'prefixes' => ['reporting.dashboard.']],
            ['key' => 'reporting.periods', 'name' => 'Reporting Periods', 'module' => 'Reporting', 'prefixes' => ['reporting.periods.']],
            ['key' => 'reporting.period_reopen', 'name' => 'Reopen Reporting Periods', 'module' => 'Reporting', 'prefixes' => ['reporting.period-reopen.']],
            ['key' => 'reporting.rate_sheets', 'name' => 'Monthly Rate Sheets', 'module' => 'Reporting', 'prefixes' => ['reporting.rate-sheets.']],
            ['key' => 'reporting.snapshots', 'name' => 'Final Monthly Snapshots', 'module' => 'Reporting', 'prefixes' => ['reporting.snapshots.']],
            ['key' => 'reporting.stock_valuation', 'name' => 'Monthly Stock Valuation', 'module' => 'Reporting', 'prefixes' => ['reporting.stock-valuation.']],
            ['key' => 'reporting.monthly_purchase', 'name' => 'Monthly Purchase Report', 'module' => 'Reporting', 'prefixes' => ['reporting.monthly-purchase.']],
            ['key' => 'reporting.monthly_stock', 'name' => 'Monthly Stock Report', 'module' => 'Reporting', 'prefixes' => ['reporting.monthly-stock.']],
            ['key' => 'reporting.monthly_part_production', 'name' => 'Monthly Part Production Report', 'module' => 'Reporting', 'prefixes' => ['reporting.monthly-part-production.']],
            ['key' => 'reporting.monthly_assembly', 'name' => 'Monthly Assembly Report', 'module' => 'Reporting', 'prefixes' => ['reporting.monthly-assembly.']],
            ['key' => 'reporting.cost_sheets', 'name' => 'Cost & Pricing Sheets', 'module' => 'Reporting', 'prefixes' => ['reporting.cost-sheets.']],
            ['key' => 'reporting.monthly_sales', 'name' => 'Monthly Sales Report', 'module' => 'Reporting', 'prefixes' => ['reporting.monthly-sales.']],
            ['key' => 'planning.demand_plans', 'name' => 'Demand Plans', 'module' => 'Supply Planning', 'prefixes' => ['planning.demand-plans.']],
            ['key' => 'planning.material_requirement_plans', 'name' => 'Material Requirements Planning', 'module' => 'Supply Planning', 'prefixes' => ['planning.material-requirement-plans.']],
            ['key' => 'planning.low_stock', 'name' => 'Low-Stock Alerts', 'module' => 'Supply Planning', 'prefixes' => ['planning.low-stock.']],
            ['key' => 'purchase.orders', 'name' => 'Purchase Orders', 'module' => 'Purchasing', 'prefixes' => ['purchase.orders.']],
            ['key' => 'purchase.receipts', 'name' => 'Purchase Receipts', 'module' => 'Purchasing', 'prefixes' => ['purchase.receipts.']],
            ['key' => 'purchase.returns', 'name' => 'Purchase Returns', 'module' => 'Purchasing', 'prefixes' => ['purchase.returns.']],
            ['key' => 'purchase.payments', 'name' => 'Supplier Payments', 'module' => 'Purchasing', 'prefixes' => ['purchase.payments.']],
            ['key' => 'purchase.supplier_dues', 'name' => 'Supplier Due Summary', 'module' => 'Purchasing', 'prefixes' => ['purchase.supplier-dues.']],
            ['key' => 'purchase.price_history', 'name' => 'Purchase Price History', 'module' => 'Purchasing', 'prefixes' => ['purchase.price-history.']],
            ['key' => 'core.warehouses', 'name' => 'Warehouses', 'module' => 'Inventory', 'prefixes' => ['inventory.warehouses.']],
            ['key' => 'core.suppliers', 'name' => 'Suppliers', 'module' => 'Master Data', 'prefixes' => ['supplier.']],
            ['key' => 'core.customers', 'name' => 'Customers', 'module' => 'Master Data', 'prefixes' => ['customer.']],
            ['key' => 'core.payment_types', 'name' => 'Payment Types', 'module' => 'Finance', 'prefixes' => ['paymentTypes.']],
            ['key' => 'core.company_settings', 'name' => 'Company Settings', 'module' => 'Administration', 'prefixes' => ['company_setting.']],
            ['key' => 'core.fiscal_years', 'name' => 'Fiscal Years', 'module' => 'Finance', 'prefixes' => ['fiscal-years.']],
            ['key' => 'core.account_types', 'name' => 'Account Types', 'module' => 'Finance', 'prefixes' => ['account-types.']],
            ['key' => 'core.accounts', 'name' => 'Accounts', 'module' => 'Finance', 'prefixes' => ['accounts.']],
            ['key' => 'core.branch_accounts', 'name' => 'Branch Accounts', 'module' => 'Finance', 'prefixes' => ['branch-accounts.']],
            ['key' => 'finance.account_mappings', 'name' => 'Finance Account Mappings', 'module' => 'Finance', 'prefixes' => ['finance.account-mappings.']],
            ['key' => 'finance.opening_balances', 'name' => 'Finance Opening Balance', 'module' => 'Finance', 'prefixes' => ['finance.opening-balances.']],
            ['key' => 'finance.cash_bank_book', 'name' => 'Cash / Bank Book', 'module' => 'Finance', 'prefixes' => ['finance.cash-bank-book.']],
            ['key' => 'finance.cash_bank_transfers', 'name' => 'Cash / Bank Transfer', 'module' => 'Finance', 'prefixes' => ['finance.cash-bank-transfers.']],
            ['key' => 'finance.expenses', 'name' => 'Expense Payments', 'module' => 'Finance', 'prefixes' => ['finance.expenses.']],
            ['key' => 'finance.expense_categories', 'name' => 'General Expense Categories', 'module' => 'Finance', 'prefixes' => ['finance.expense-categories.']],
            ['key' => 'finance.capital_investments', 'name' => 'Capital Investments', 'module' => 'Finance', 'prefixes' => ['finance.capital-investments.']],
            ['key' => 'finance.capital_withdrawals', 'name' => 'Capital Withdrawals', 'module' => 'Finance', 'prefixes' => ['finance.capital-withdrawals.']],
            ['key' => 'finance.loan_receipts', 'name' => 'Owner / Partner Loans', 'module' => 'Finance', 'prefixes' => ['finance.loan-receipts.']],
            ['key' => 'finance.loan_repayments', 'name' => 'Loan Repayments', 'module' => 'Finance', 'prefixes' => ['finance.loan-repayments.']],
            ['key' => 'finance.fiscal_year_closings', 'name' => 'Fiscal Year Closings', 'module' => 'Finance', 'prefixes' => ['finance.fiscal-year-closings.']],
            ['key' => 'finance.journals', 'name' => 'Journal Entries', 'module' => 'Finance', 'prefixes' => ['finance.journals.']],
            ['key' => 'finance.account_ledger', 'name' => 'Account Ledger', 'module' => 'Finance', 'prefixes' => ['finance.account-ledger.']],
            ['key' => 'finance.trial_balance', 'name' => 'Trial Balance', 'module' => 'Finance', 'prefixes' => ['finance.trial-balance.']],
        ];

        if ($permissionKey !== null) {
            $catalogue = array_filter($catalogue, fn (array $definition): bool => $definition['key'] === $permissionKey);
        }

        $protectedRoutes = collect(Route::getRoutes())
            ->filter(fn ($route) => $route->getName() && in_array('perm', $route->gatherMiddleware(), true))
            ->map(fn ($route) => $route->getName())
            ->unique()
            ->values();

        DB::transaction(function () use ($catalogue, $protectedRoutes) {
            foreach ($catalogue as $sort => $definition) {
                $routeNames = $protectedRoutes
                    ->filter(fn (string $name) => collect($definition['prefixes'])
                        ->contains(fn (string $prefix) => str_starts_with($name, $prefix)))
                    ->values();

                $permission = Permission::withTrashed()->firstOrNew(['key' => $definition['key']]);
                $permission->fill([
                    'name' => $definition['name'],
                    'module' => $definition['module'],
                    'type' => 'route',
                    'description' => 'Generated from the current retained application routes.',
                    'sort' => ($sort + 1) * 10,
                    'is_active' => true,
                ]);
                $permission->deleted_at = null;
                $permission->save();

                DB::table('permission_routes')->where('permission_id', $permission->id)->delete();

                if ($routeNames->isNotEmpty()) {
                    DB::table('permission_routes')->whereIn('route_name', $routeNames)->delete();
                    DB::table('permission_routes')->insert(
                        $routeNames->map(fn (string $name) => [
                            'permission_id' => $permission->id,
                            'route_name' => $name,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ])->all()
                    );
                }
            }
        });

        Cache::forget('perm_map');
        Cache::forget('perm_key_map');
        Cache::forget('perm_id_by_key');
    }
}
