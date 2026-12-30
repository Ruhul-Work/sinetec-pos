<?php

use App\Http\Controllers\backend\AccountController;
use App\Http\Controllers\backend\AccountLedgerController;
use App\Http\Controllers\backend\AccountTypeController;
use App\Http\Controllers\backend\BranchAccountController;
use App\Http\Controllers\backend\BrandController;
use App\Http\Controllers\backend\CapitalInvestmentController;
use App\Http\Controllers\backend\CapitalWithdrawalController;
use App\Http\Controllers\backend\CashBankBookController;
use App\Http\Controllers\backend\CashBankTransferController;
use App\Http\Controllers\backend\CompanySettingController;
use App\Http\Controllers\backend\CountryController;
use App\Http\Controllers\backend\CustomerController;
use App\Http\Controllers\backend\CustomerReceivableController;
use App\Http\Controllers\backend\DemandPlanController;
use App\Http\Controllers\backend\DistrictController;
use App\Http\Controllers\backend\DivisionController;
use App\Http\Controllers\backend\DomainUnitMappingController;
use App\Http\Controllers\backend\ExpenseCategoryController;
use App\Http\Controllers\backend\ExpenseController;
use App\Http\Controllers\backend\FinanceAccountMappingController;
use App\Http\Controllers\backend\FinanceOpeningBalanceController;
use App\Http\Controllers\backend\FinishedProductCategoryController;
use App\Http\Controllers\backend\FinishedProductController;
use App\Http\Controllers\backend\FinishedProductLabelController;
use App\Http\Controllers\backend\FinishedProductReorderLevelController;
use App\Http\Controllers\backend\FiscalYearClosingController;
use App\Http\Controllers\backend\FiscalYearController;
use App\Http\Controllers\backend\JournalController;
use App\Http\Controllers\backend\LoanReceiptController;
use App\Http\Controllers\backend\LoanRepaymentController;
use App\Http\Controllers\backend\LowStockReportController;
use App\Http\Controllers\backend\MaterialRequirementPlanController;
use App\Http\Controllers\backend\MonthlyAssemblyReportController;
use App\Http\Controllers\backend\AssemblyCostSheetReportController;
use App\Http\Controllers\backend\MonthlyPartProductionReportController;
use App\Http\Controllers\backend\MonthlyPurchaseReportController;
use App\Http\Controllers\backend\MonthlyRateSheetController;
use App\Http\Controllers\backend\MonthlyReportSnapshotController;
use App\Http\Controllers\backend\MonthlySalesReportController;
use App\Http\Controllers\backend\MonthlyStockReportController;
use App\Http\Controllers\backend\OpeningStockController;
use App\Http\Controllers\backend\PartBomController;
use App\Http\Controllers\backend\PartCategoryController;
use App\Http\Controllers\backend\PartController;
use App\Http\Controllers\backend\ProductAttributeController;
use App\Http\Controllers\backend\PartProductionController;
use App\Http\Controllers\backend\PartReorderLevelController;
use App\Http\Controllers\backend\PartSupplierController;
use App\Http\Controllers\backend\PaymentTypeController;
use App\Http\Controllers\backend\PosSaleController;
use App\Http\Controllers\backend\ProductAssemblyController;
use App\Http\Controllers\backend\ProductBomController;
use App\Http\Controllers\backend\ProductionExpenseCategoryController;
use App\Http\Controllers\backend\PurchaseOrderController;
use App\Http\Controllers\backend\PurchasePaymentController;
use App\Http\Controllers\backend\PurchasePriceHistoryController;
use App\Http\Controllers\backend\PurchaseReceiptController;
use App\Http\Controllers\backend\PurchaseReturnController;
use App\Http\Controllers\backend\RawMaterialCategoryController;
use App\Http\Controllers\backend\RawMaterialController;
use App\Http\Controllers\backend\RawMaterialReorderLevelController;
use App\Http\Controllers\backend\RawMaterialSupplierController;
use App\Http\Controllers\backend\ReportingDashboardController;
use App\Http\Controllers\backend\ReportingPeriodController;
use App\Http\Controllers\backend\SaleReturnController;
use App\Http\Controllers\backend\SalesReconciliationController;
use App\Http\Controllers\backend\StockAdjustmentController;
use App\Http\Controllers\backend\StockLedgerController;
use App\Http\Controllers\backend\StockTransferController;
use App\Http\Controllers\backend\StockValuationController;
use App\Http\Controllers\backend\SupplierController;
use App\Http\Controllers\backend\SupplierDueSummaryController;
use App\Http\Controllers\backend\TrialBalanceController;
use App\Http\Controllers\backend\UnitController;
use App\Http\Controllers\backend\UnitConversionController;
use App\Http\Controllers\backend\UpazilaController;
use App\Http\Controllers\backend\WarehouseController;
use App\Http\Controllers\backend\WholesaleSaleController;
use Illuminate\Support\Facades\Route;

/*
| Legacy product, purchase, stock, POS, old finance posting, report and
| e-commerce routes are intentionally unavailable while the electronics
| manufacturing modules are rebuilt.
*/
Route::middleware(['web', 'auth', 'perm', 'branchscope'])->group(function () {
    Route::prefix('country')->name('country.')->group(function () {
        Route::get('countries', [CountryController::class, 'index'])->name('countries.index');
        Route::get('countries/create-modal', [CountryController::class, 'createModal'])->name('countries.createModal');
        Route::post('countries/list', [CountryController::class, 'listAjax'])->name('countries.list.ajax');
        Route::post('countries', [CountryController::class, 'store'])->name('countries.store');
        Route::get('countries/{country}/edit-modal', [CountryController::class, 'editModal'])->whereNumber('country')->name('countries.editModal');
        Route::get('countries/{country}', [CountryController::class, 'show'])->name('countries.show');
        Route::put('countries/{country}', [CountryController::class, 'update'])->name('countries.update');
        Route::delete('countries/{country}', [CountryController::class, 'destroy'])->name('countries.destroy');
    });

    Route::prefix('division')->name('division.')->group(function () {
        Route::get('divisions', [DivisionController::class, 'index'])->name('divisions.index');
        Route::get('divisions/create-modal', [DivisionController::class, 'createModal'])->name('divisions.createModal');
        Route::post('divisions/list', [DivisionController::class, 'listAjax'])->name('divisions.list.ajax');
        Route::post('divisions', [DivisionController::class, 'store'])->name('divisions.store');
        Route::get('divisions/{division}/edit-modal', [DivisionController::class, 'editModal'])->whereNumber('division')->name('divisions.editModal');
        Route::get('divisions/{division}', [DivisionController::class, 'show'])->name('divisions.show');
        Route::put('divisions/{division}', [DivisionController::class, 'update'])->name('divisions.update');
        Route::delete('divisions/{division}', [DivisionController::class, 'destroy'])->name('divisions.destroy');
    });

    Route::prefix('district')->name('district.')->group(function () {
        Route::get('districts', [DistrictController::class, 'index'])->name('districts.index');
        Route::get('districts/create-modal', [DistrictController::class, 'createModal'])->name('districts.createModal');
        Route::post('districts/list', [DistrictController::class, 'listAjax'])->name('districts.list.ajax');
        Route::post('districts', [DistrictController::class, 'store'])->name('districts.store');
        Route::get('districts/{district}/edit-modal', [DistrictController::class, 'editModal'])->whereNumber('district')->name('districts.editModal');
        Route::get('districts/{district}', [DistrictController::class, 'show'])->name('districts.show');
        Route::put('districts/{district}', [DistrictController::class, 'update'])->name('districts.update');
        Route::delete('districts/{district}', [DistrictController::class, 'destroy'])->name('districts.destroy');
    });

    Route::prefix('upazila')->name('upazila.')->group(function () {
        Route::get('upazilas', [UpazilaController::class, 'index'])->name('upazilas.index');
        Route::get('upazilas/create-modal', [UpazilaController::class, 'createModal'])->name('upazilas.createModal');
        Route::post('upazilas/list', [UpazilaController::class, 'listAjax'])->name('upazilas.list.ajax');
        Route::post('upazilas', [UpazilaController::class, 'store'])->name('upazilas.store');
        Route::get('upazilas/{upazila}/edit-modal', [UpazilaController::class, 'editModal'])->whereNumber('upazila')->name('upazilas.editModal');
        Route::get('upazilas/{upazila}', [UpazilaController::class, 'show'])->name('upazilas.show');
        Route::put('upazilas/{upazila}', [UpazilaController::class, 'update'])->name('upazilas.update');
        Route::delete('upazilas/{upazila}', [UpazilaController::class, 'destroy'])->name('upazilas.destroy');
    });

    Route::prefix('brands')->name('brand.brands.')->group(function () {
        Route::get('/', [BrandController::class, 'index'])->name('index');
        Route::get('create', [BrandController::class, 'createModal'])->name('create');
        Route::post('list', [BrandController::class, 'listAjax'])->name('list.ajax');
        Route::post('/', [BrandController::class, 'store'])->name('store');
        Route::get('{brand}/edit', [BrandController::class, 'editModal'])->whereNumber('brand')->name('edit');
        Route::put('{brand}', [BrandController::class, 'update'])->name('update');
        Route::get('{brand}', [BrandController::class, 'show'])->name('show');
        Route::delete('{brand}', [BrandController::class, 'destroy'])->name('destroy');
        Route::get('select2/type', [BrandController::class, 'select2'])->name('select2');
    });

    Route::prefix('units')->name('units.')->group(function () {
        Route::get('/', [UnitController::class, 'index'])->name('index');
        Route::post('list', [UnitController::class, 'listAjax'])->name('list.ajax');
        Route::get('create-modal', [UnitController::class, 'createModal'])->name('createModal');
        Route::post('/', [UnitController::class, 'store'])->name('store');
        Route::get('quick', [UnitController::class, 'quick'])->name('quick');
        Route::get('select2', [UnitController::class, 'select2'])->name('select2');

        Route::prefix('conversions')->name('conversions.')->group(function () {
            Route::get('/', [UnitConversionController::class, 'index'])->name('index');
            Route::post('list', [UnitConversionController::class, 'listAjax'])->name('list.ajax');
            Route::get('create-modal', [UnitConversionController::class, 'createModal'])->name('createModal');
            Route::post('/', [UnitConversionController::class, 'store'])->name('store');
            Route::get('{unitConversion}/edit-modal', [UnitConversionController::class, 'editModal'])->name('editModal');
            Route::put('{unitConversion}', [UnitConversionController::class, 'update'])->name('update');
            Route::delete('{unitConversion}', [UnitConversionController::class, 'destroy'])->name('destroy');
        });

        Route::get('{unit}/edit-modal', [UnitController::class, 'editModal'])->name('editModal');
        Route::put('{unit}', [UnitController::class, 'update'])->name('update');
        Route::delete('{unit}', [UnitController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('inventory')->name('inventory.')->group(function () {
        $categoryRoutes = function (string $uri, string $name, string $controller): void {
            Route::prefix($uri)->name($name.'.')->controller($controller)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('list', 'listAjax')->name('list.ajax');
                Route::get('create-modal', 'createModal')->name('createModal');
                Route::post('/', 'store')->name('store');
                Route::get('select2', 'select2')->name('select2');
                Route::get('{category}/edit-modal', 'editModal')->whereNumber('category')->name('editModal');
                Route::put('{category}', 'update')->whereNumber('category')->name('update');
                Route::delete('{category}', 'destroy')->whereNumber('category')->name('destroy');
            });
        };

        $categoryRoutes('raw-material-categories', 'raw-material-categories', RawMaterialCategoryController::class);
        $categoryRoutes('part-categories', 'part-categories', PartCategoryController::class);
        $categoryRoutes('finished-product-categories', 'finished-product-categories', FinishedProductCategoryController::class);

        Route::prefix('raw-materials')->name('raw-materials.')->controller(RawMaterialController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('list', 'listAjax')->name('list.ajax');
            Route::get('create-modal', 'createModal')->name('createModal');
            Route::post('/', 'store')->name('store');
            Route::get('select2', 'select2')->name('select2');
            Route::get('{rawMaterial}/edit-modal', 'editModal')->whereNumber('rawMaterial')->name('editModal');
            Route::put('{rawMaterial}', 'update')->whereNumber('rawMaterial')->name('update');
            Route::delete('{rawMaterial}', 'destroy')->whereNumber('rawMaterial')->name('destroy');
        });

        Route::prefix('parts')->name('parts.')->controller(PartController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('list', 'listAjax')->name('list.ajax');
            Route::post('recipe-estimate', 'recipeEstimate')->name('recipe-estimate');
            Route::get('create', 'create')->name('create');
            Route::get('recipe-materials', 'recipeMaterials')->name('recipe-materials');
            Route::get('recipe-materials/{rawMaterial}/units', 'recipeMaterialUnits')
                ->whereNumber('rawMaterial')->name('recipe-material-units');
            Route::post('/', 'store')->name('store');
            Route::get('select2', 'select2')->name('select2');
            Route::get('{part}/edit-modal', 'editModal')->whereNumber('part')->name('editModal');
            Route::put('{part}', 'update')->whereNumber('part')->name('update');
            Route::delete('{part}', 'destroy')->whereNumber('part')->name('destroy');
        });

        Route::prefix('finished-products')->name('finished-products.')->controller(FinishedProductController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('families', 'familiesModal')->name('families.index');
            Route::get('families/create-modal', 'createFamilyModal')->name('families.createModal');
            Route::post('families', 'storeFamily')->name('families.store');
            Route::get('families/{family}/edit-modal', 'editFamilyModal')->whereNumber('family')->name('families.editModal');
            Route::put('families/{family}', 'updateFamily')->whereNumber('family')->name('families.update');
            Route::post('list', 'listAjax')->name('list.ajax');
            Route::get('create-modal', 'createModal')->name('createModal');
            Route::post('/', 'store')->name('store');
            Route::get('select2', 'select2')->name('select2');
            Route::get('{finishedProduct}/edit-modal', 'editModal')->whereNumber('finishedProduct')->name('editModal');
            Route::put('{finishedProduct}', 'update')->whereNumber('finishedProduct')->name('update');
            Route::delete('{finishedProduct}', 'destroy')->whereNumber('finishedProduct')->name('destroy');
        });

        Route::prefix('product-attributes')->name('product-attributes.')
            ->controller(ProductAttributeController::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('list', 'listAjax')->name('list.ajax');
                Route::get('{kind}/create-modal', 'createModal')->whereIn('kind', ['model', 'type', 'color'])->name('createModal');
                Route::post('{kind}', 'store')->whereIn('kind', ['model', 'type', 'color'])->name('store');
                Route::get('{attribute}/edit-modal', 'editModal')->whereNumber('attribute')->name('editModal');
                Route::put('{attribute}', 'update')->whereNumber('attribute')->name('update');
            });

        Route::prefix('barcode-labels')->name('barcode-labels.')->controller(FinishedProductLabelController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('products', 'products')->name('products');
            Route::post('preview', 'preview')->name('preview');
        });

        Route::prefix('item-units/{domain}')
            ->name('item-units.')
            ->controller(DomainUnitMappingController::class)
            ->where(['domain' => 'raw-materials|parts|finished-products'])
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('list', 'listAjax')->name('list.ajax');
                Route::get('create-modal', 'createModal')->name('createModal');
                Route::post('/', 'store')->name('store');
                Route::get('item/{item}/base-unit', 'itemBaseUnit')->whereNumber('item')->name('item-base-unit');
                Route::get('{mapping}/edit-modal', 'editModal')->whereNumber('mapping')->name('editModal');
                Route::put('{mapping}', 'update')->whereNumber('mapping')->name('update');
                Route::delete('{mapping}', 'destroy')->whereNumber('mapping')->name('destroy');
            });

        Route::prefix('raw-material-suppliers')->name('raw-material-suppliers.')->controller(RawMaterialSupplierController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('list', 'listAjax')->name('list.ajax');
            Route::get('create-modal', 'createModal')->name('createModal');
            Route::post('/', 'store')->name('store');
            Route::get('items/select2', 'itemSelect2')->name('items.select2');
            Route::get('suppliers/select2', 'supplierSelect2')->name('suppliers.select2');
            Route::get('{mapping}/edit-modal', 'editModal')->whereNumber('mapping')->name('editModal');
            Route::put('{mapping}', 'update')->whereNumber('mapping')->name('update');
            Route::delete('{mapping}', 'destroy')->whereNumber('mapping')->name('destroy');
        });

        Route::prefix('part-suppliers')->name('part-suppliers.')->controller(PartSupplierController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('list', 'listAjax')->name('list.ajax');
            Route::get('create-modal', 'createModal')->name('createModal');
            Route::post('/', 'store')->name('store');
            Route::get('items/select2', 'itemSelect2')->name('items.select2');
            Route::get('suppliers/select2', 'supplierSelect2')->name('suppliers.select2');
            Route::get('{mapping}/edit-modal', 'editModal')->whereNumber('mapping')->name('editModal');
            Route::put('{mapping}', 'update')->whereNumber('mapping')->name('update');
            Route::delete('{mapping}', 'destroy')->whereNumber('mapping')->name('destroy');
        });

        Route::prefix('raw-material-reorder-levels')
            ->name('raw-material-reorder-levels.')
            ->controller(RawMaterialReorderLevelController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('list', 'listAjax')->name('list.ajax');
                Route::get('create-modal', 'createModal')->name('createModal');
                Route::post('/', 'store')->name('store');
                Route::get('items/select2', 'itemSelect2')->name('items.select2');
                Route::get('warehouses/select2', 'warehouseSelect2')->name('warehouses.select2');
                Route::get('{level}/edit-modal', 'editModal')->whereNumber('level')->name('editModal');
                Route::put('{level}', 'update')->whereNumber('level')->name('update');
                Route::delete('{level}', 'destroy')->whereNumber('level')->name('destroy');
            });

        Route::prefix('part-reorder-levels')->name('part-reorder-levels.')->controller(PartReorderLevelController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('list', 'listAjax')->name('list.ajax');
            Route::get('create-modal', 'createModal')->name('createModal');
            Route::post('/', 'store')->name('store');
            Route::get('items/select2', 'itemSelect2')->name('items.select2');
            Route::get('warehouses/select2', 'warehouseSelect2')->name('warehouses.select2');
            Route::get('{level}/edit-modal', 'editModal')->whereNumber('level')->name('editModal');
            Route::put('{level}', 'update')->whereNumber('level')->name('update');
            Route::delete('{level}', 'destroy')->whereNumber('level')->name('destroy');
        });

        Route::prefix('finished-product-reorder-levels')
            ->name('finished-product-reorder-levels.')
            ->controller(FinishedProductReorderLevelController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('list', 'listAjax')->name('list.ajax');
                Route::get('create-modal', 'createModal')->name('createModal');
                Route::post('/', 'store')->name('store');
                Route::get('items/select2', 'itemSelect2')->name('items.select2');
                Route::get('warehouses/select2', 'warehouseSelect2')->name('warehouses.select2');
                Route::get('{level}/edit-modal', 'editModal')->whereNumber('level')->name('editModal');
                Route::put('{level}', 'update')->whereNumber('level')->name('update');
                Route::delete('{level}', 'destroy')->whereNumber('level')->name('destroy');
            });

        Route::prefix('opening-stocks')->name('opening-stocks.')->controller(OpeningStockController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('list', 'listAjax')->name('list.ajax');
            Route::get('create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('items/select2', 'itemSelect2')->name('items.select2');
            Route::get('units/select2', 'unitSelect2')->name('units.select2');
            Route::get('{openingStock}', 'show')->whereNumber('openingStock')->name('show');
            Route::get('{openingStock}/edit', 'edit')->whereNumber('openingStock')->name('edit');
            Route::put('{openingStock}', 'update')->whereNumber('openingStock')->name('update');
            Route::patch('{openingStock}/approve', 'approve')->whereNumber('openingStock')->name('approve');
            Route::patch('{openingStock}/post', 'post')->whereNumber('openingStock')->name('post');
            Route::delete('{openingStock}', 'destroy')->whereNumber('openingStock')->name('destroy');
        });

        Route::prefix('stock-transfers')->name('stock-transfers.')->controller(StockTransferController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('list', 'listAjax')->name('list.ajax');
            Route::get('create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('items/select2', 'itemSelect2')->name('items.select2');
            Route::get('units/select2', 'unitSelect2')->name('units.select2');
            Route::get('{stockTransfer}', 'show')->whereNumber('stockTransfer')->name('show');
            Route::get('{stockTransfer}/edit', 'edit')->whereNumber('stockTransfer')->name('edit');
            Route::put('{stockTransfer}', 'update')->whereNumber('stockTransfer')->name('update');
            Route::patch('{stockTransfer}/post', 'post')->whereNumber('stockTransfer')->name('post');
            Route::delete('{stockTransfer}', 'destroy')->whereNumber('stockTransfer')->name('destroy');
        });

        Route::prefix('stock-adjustments')->name('stock-adjustments.')->controller(StockAdjustmentController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('list', 'listAjax')->name('list.ajax');
            Route::get('create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('items/select2', 'itemSelect2')->name('items.select2');
            Route::get('units/select2', 'unitSelect2')->name('units.select2');
            Route::get('{stockAdjustment}', 'show')->whereNumber('stockAdjustment')->name('show');
            Route::get('{stockAdjustment}/edit', 'edit')->whereNumber('stockAdjustment')->name('edit');
            Route::put('{stockAdjustment}', 'update')->whereNumber('stockAdjustment')->name('update');
            Route::patch('{stockAdjustment}/approve', 'approve')->whereNumber('stockAdjustment')->name('approve');
            Route::patch('{stockAdjustment}/post', 'post')->whereNumber('stockAdjustment')->name('post');
            Route::delete('{stockAdjustment}', 'destroy')->whereNumber('stockAdjustment')->name('destroy');
        });

        Route::prefix('stock-ledger')->name('stock-ledger.')->controller(StockLedgerController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('list', 'listAjax')->name('list.ajax');
            Route::get('items/select2', 'itemSelect2')->name('items.select2');
        });

        Route::get('warehouses', [WarehouseController::class, 'index'])->name('warehouses.index');
        Route::post('warehouses/list', [WarehouseController::class, 'listAjax'])->name('warehouses.list.ajax');
        Route::get('warehouses/create-modal', [WarehouseController::class, 'createModal'])->name('warehouses.createModal');
        Route::get('warehouses/{warehouse}/edit-modal', [WarehouseController::class, 'editModal'])->name('warehouses.editModal');
        Route::post('warehouses', [WarehouseController::class, 'store'])->name('warehouses.store');
        Route::put('warehouses/{warehouse}', [WarehouseController::class, 'update'])->name('warehouses.update');
        Route::delete('warehouses/{warehouse}', [WarehouseController::class, 'destroy'])->name('warehouses.destroy');
        Route::get('warehouses/select2', [WarehouseController::class, 'select2'])->name('warehouses.select2');
        Route::get('warehouses/{warehouse}/ajax', [WarehouseController::class, 'showForAjax'])->name('warehouses.showForAjax');
    });

    Route::prefix('purchase')->name('purchase.')->group(function () {
        Route::prefix('orders')->name('orders.')->controller(PurchaseOrderController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('list', 'listAjax')->name('list.ajax');
            Route::get('create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('items/select2', 'itemSelect2')->name('items.select2');
            Route::get('units/select2', 'unitSelect2')->name('units.select2');
            Route::get('{purchaseOrder}', 'show')->whereNumber('purchaseOrder')->name('show');
            Route::get('{purchaseOrder}/edit', 'edit')->whereNumber('purchaseOrder')->name('edit');
            Route::put('{purchaseOrder}', 'update')->whereNumber('purchaseOrder')->name('update');
            Route::patch('{purchaseOrder}/approve', 'approve')->whereNumber('purchaseOrder')->name('approve');
            Route::patch('{purchaseOrder}/cancel', 'cancel')->whereNumber('purchaseOrder')->name('cancel');
            Route::delete('{purchaseOrder}', 'destroy')->whereNumber('purchaseOrder')->name('destroy');
        });

        Route::prefix('receipts')->name('receipts.')->controller(PurchaseReceiptController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('list', 'listAjax')->name('list.ajax');
            Route::get('create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('items/select2', 'itemSelect2')->name('items.select2');
            Route::get('units/select2', 'unitSelect2')->name('units.select2');
            Route::get('{purchaseReceipt}', 'show')->whereNumber('purchaseReceipt')->name('show');
            Route::get('{purchaseReceipt}/edit', 'edit')->whereNumber('purchaseReceipt')->name('edit');
            Route::put('{purchaseReceipt}', 'update')->whereNumber('purchaseReceipt')->name('update');
            Route::patch('{purchaseReceipt}/post', 'post')->whereNumber('purchaseReceipt')->name('post');
            Route::delete('{purchaseReceipt}', 'destroy')->whereNumber('purchaseReceipt')->name('destroy');
        });

        Route::prefix('returns')->name('returns.')->controller(PurchaseReturnController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('list', 'listAjax')->name('list.ajax');
            Route::get('create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('{purchaseReturn}', 'show')->whereNumber('purchaseReturn')->name('show');
            Route::get('{purchaseReturn}/edit', 'edit')->whereNumber('purchaseReturn')->name('edit');
            Route::put('{purchaseReturn}', 'update')->whereNumber('purchaseReturn')->name('update');
            Route::patch('{purchaseReturn}/post', 'post')->whereNumber('purchaseReturn')->name('post');
            Route::delete('{purchaseReturn}', 'destroy')->whereNumber('purchaseReturn')->name('destroy');
        });
    });

    Route::prefix('production/part-boms')->name('production.part-boms.')->controller(PartBomController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('list', 'listAjax')->name('list.ajax');
        Route::get('create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('parts/select2', 'partSelect2')->name('parts.select2');
        Route::get('raw-materials/{rawMaterial}/units', 'rawMaterialUnits')->whereNumber('rawMaterial')->name('raw-material-units');
        Route::get('{partBom}', 'show')->whereNumber('partBom')->name('show');
        Route::get('{partBom}/edit', 'edit')->whereNumber('partBom')->name('edit');
        Route::put('{partBom}', 'update')->whereNumber('partBom')->name('update');
        Route::get('{partBom}/validity-modal', 'validityModal')->whereNumber('partBom')->name('validityModal');
        Route::patch('{partBom}/validity', 'extendValidity')->whereNumber('partBom')->name('extend-validity');
        Route::patch('{partBom}/activate', 'activate')->whereNumber('partBom')->name('activate');
        Route::patch('{partBom}/deactivate', 'deactivate')->whereNumber('partBom')->name('deactivate');
        Route::delete('{partBom}', 'destroy')->whereNumber('partBom')->name('destroy');
    });

    Route::prefix('production/product-boms')
        ->name('production.product-boms.')
        ->controller(ProductBomController::class)
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('list', 'listAjax')->name('list.ajax');
            Route::get('create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('finished-products/select2', 'finishedProductSelect2')
                ->name('finished-products.select2');
            Route::get('components/select2', 'componentSelect2')
                ->name('components.select2');
            Route::get('components/{componentType}/{component}/units', 'componentUnits')
                ->where([
                    'componentType' => 'raw-material|part',
                    'component' => '[0-9]+',
                ])
                ->name('component-units');
            Route::get('{productBom}', 'show')->whereNumber('productBom')->name('show');
            Route::get('{productBom}/edit', 'edit')->whereNumber('productBom')->name('edit');
            Route::put('{productBom}', 'update')->whereNumber('productBom')->name('update');
            Route::get('{productBom}/validity-modal', 'validityModal')
                ->whereNumber('productBom')
                ->name('validityModal');
            Route::patch('{productBom}/validity', 'extendValidity')
                ->whereNumber('productBom')
                ->name('extend-validity');
            Route::patch('{productBom}/activate', 'activate')
                ->whereNumber('productBom')
                ->name('activate');
            Route::patch('{productBom}/deactivate', 'deactivate')
                ->whereNumber('productBom')
                ->name('deactivate');
            Route::delete('{productBom}', 'destroy')
                ->whereNumber('productBom')
                ->name('destroy');
        });

    Route::prefix('production/expense-categories')
        ->name('production.expense-categories.')
        ->controller(ProductionExpenseCategoryController::class)
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('list', 'listAjax')->name('list.ajax');
            Route::get('create-modal', 'createModal')->name('createModal');
            Route::post('/', 'store')->name('store');
            Route::get('{expenseCategory}/edit-modal', 'editModal')
                ->whereNumber('expenseCategory')
                ->name('editModal');
            Route::put('{expenseCategory}', 'update')
                ->whereNumber('expenseCategory')
                ->name('update');
            Route::delete('{expenseCategory}', 'destroy')
                ->whereNumber('expenseCategory')
                ->name('destroy');
        });

    Route::prefix('production/part-productions')->name('production.part-productions.')->controller(PartProductionController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('list', 'listAjax')->name('list.ajax');
        Route::get('create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('bom/{partBom}/plan', 'bomPlan')->whereNumber('partBom')->name('bom-plan');
        Route::get('{partProduction}', 'show')->whereNumber('partProduction')->name('show');
        Route::get('{partProduction}/edit', 'edit')->whereNumber('partProduction')->name('edit');
        Route::put('{partProduction}', 'update')->whereNumber('partProduction')->name('update');
        Route::patch('{partProduction}/complete', 'complete')->whereNumber('partProduction')->name('complete');
        Route::delete('{partProduction}', 'destroy')->whereNumber('partProduction')->name('destroy');
    });

    Route::prefix('production/product-assemblies')
        ->name('production.product-assemblies.')
        ->controller(ProductAssemblyController::class)
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('list', 'listAjax')->name('list.ajax');
            Route::get('create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('bom/{productBom}/plan', 'bomPlan')->whereNumber('productBom')->name('bom-plan');
            Route::get('{productAssembly}', 'show')->whereNumber('productAssembly')->name('show');
            Route::get('{productAssembly}/edit', 'edit')->whereNumber('productAssembly')->name('edit');
            Route::put('{productAssembly}', 'update')->whereNumber('productAssembly')->name('update');
            Route::patch('{productAssembly}/complete', 'complete')->whereNumber('productAssembly')->name('complete');
            Route::delete('{productAssembly}', 'destroy')->whereNumber('productAssembly')->name('destroy');
        });

    Route::prefix('sales/pos')
        ->name('sales.pos.')
        ->controller(PosSaleController::class)
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('list', 'listAjax')->name('list.ajax');
            Route::get('create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('catalog', 'catalog')->name('catalog');
            Route::get('products/{finishedProduct}/units', 'units')
                ->whereNumber('finishedProduct')
                ->name('units');
            Route::patch('{posSale}/reopen', 'reopen')->whereNumber('posSale')->name('reopen');
            Route::patch('{posSale}/post', 'post')->whereNumber('posSale')->name('post');
            Route::get('{posSale}/receipt', 'receipt')->whereNumber('posSale')->name('receipt');
            Route::get('{posSale}', 'show')->whereNumber('posSale')->name('show');
            Route::get('{posSale}/edit', 'edit')->whereNumber('posSale')->name('edit');
            Route::put('{posSale}', 'update')->whereNumber('posSale')->name('update');
            Route::delete('{posSale}', 'destroy')->whereNumber('posSale')->name('destroy');
        });

    Route::prefix('sales/wholesale')
        ->name('sales.wholesale.')
        ->controller(WholesaleSaleController::class)
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('list', 'listAjax')->name('list.ajax');
            Route::get('create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('products', 'products')->name('products');
            Route::get('products/{finishedProduct}/units', 'units')
                ->whereNumber('finishedProduct')
                ->name('units');
            Route::patch('{wholesaleSale}/reopen', 'reopen')
                ->whereNumber('wholesaleSale')
                ->name('reopen');
            Route::patch('{wholesaleSale}/post', 'post')
                ->whereNumber('wholesaleSale')
                ->name('post');
            Route::get('{wholesaleSale}/invoice', 'invoice')
                ->whereNumber('wholesaleSale')
                ->name('invoice');
            Route::get('{wholesaleSale}', 'show')->whereNumber('wholesaleSale')->name('show');
            Route::get('{wholesaleSale}/edit', 'edit')->whereNumber('wholesaleSale')->name('edit');
            Route::put('{wholesaleSale}', 'update')->whereNumber('wholesaleSale')->name('update');
            Route::delete('{wholesaleSale}', 'destroy')->whereNumber('wholesaleSale')->name('destroy');
        });

    Route::prefix('sales/customer-receivables')
        ->name('sales.customer-receivables.')
        ->controller(CustomerReceivableController::class)
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('list', 'listAjax')->name('list.ajax');
            Route::get('{sale}/collect-modal', 'collectModal')
                ->whereNumber('sale')
                ->name('collect-modal');
            Route::post('{sale}/collect', 'collect')
                ->whereNumber('sale')
                ->name('collect');
            Route::get('receipts/{customerReceipt}/print', 'receipt')
                ->whereNumber('customerReceipt')
                ->name('receipt');
        });

    Route::prefix('sales/returns')
        ->name('sales.returns.')
        ->controller(SaleReturnController::class)
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('list', 'listAjax')->name('list.ajax');
            Route::get('create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('{saleReturn}', 'show')->whereNumber('saleReturn')->name('show');
            Route::get('{saleReturn}/edit', 'edit')->whereNumber('saleReturn')->name('edit');
            Route::put('{saleReturn}', 'update')->whereNumber('saleReturn')->name('update');
            Route::get('{saleReturn}/post-modal', 'postModal')
                ->whereNumber('saleReturn')
                ->name('post-modal');
            Route::post('{saleReturn}/post', 'post')
                ->whereNumber('saleReturn')
                ->name('post');
            Route::delete('{saleReturn}', 'destroy')->whereNumber('saleReturn')->name('destroy');
        });

    Route::get('sales/reconciliation', [SalesReconciliationController::class, 'index'])
        ->name('sales.reconciliation.index');

    Route::get('reporting', [ReportingDashboardController::class, 'index'])
        ->name('reporting.dashboard.index');
    Route::prefix('supply-planning/demand-plans')
        ->name('planning.demand-plans.')
        ->controller(DemandPlanController::class)
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('list', 'listAjax')->name('list.ajax');
            Route::get('create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('{demandPlan}', 'show')->whereNumber('demandPlan')->name('show');
            Route::get('{demandPlan}/edit', 'edit')->whereNumber('demandPlan')->name('edit');
            Route::put('{demandPlan}', 'update')->whereNumber('demandPlan')->name('update');
            Route::patch('{demandPlan}/approve', 'approve')->whereNumber('demandPlan')->name('approve');
            Route::patch('{demandPlan}/cancel', 'cancel')->whereNumber('demandPlan')->name('cancel');
            Route::delete('{demandPlan}', 'destroy')->whereNumber('demandPlan')->name('destroy');
        });
    Route::prefix('supply-planning/material-requirement-plans')
        ->name('planning.material-requirement-plans.')
        ->controller(MaterialRequirementPlanController::class)
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('list', 'listAjax')->name('list.ajax');
            Route::get('create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::post('from-demand/{demandPlan}', 'generateFromDemand')
                ->whereNumber('demandPlan')
                ->name('generate-from-demand');
            Route::get('{materialRequirementPlan}', 'show')
                ->whereNumber('materialRequirementPlan')
                ->name('show');
            Route::patch('{materialRequirementPlan}/approve', 'approve')
                ->whereNumber('materialRequirementPlan')
                ->name('approve');
            Route::patch('{materialRequirementPlan}/cancel', 'cancel')
                ->whereNumber('materialRequirementPlan')
                ->name('cancel');
            Route::delete('{materialRequirementPlan}', 'destroy')
                ->whereNumber('materialRequirementPlan')
                ->name('destroy');
        });
    Route::prefix('supply-planning/low-stock')
        ->name('planning.low-stock.')
        ->controller(LowStockReportController::class)
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('list', 'listAjax')->name('list.ajax');
        });
    Route::prefix('reporting/rate-sheets')->name('reporting.rate-sheets.')->group(function () {
        Route::get('/', [MonthlyRateSheetController::class, 'index'])->name('index');
        Route::post('list', [MonthlyRateSheetController::class, 'listAjax'])->name('list.ajax');
        Route::post('periods/{period}', [MonthlyRateSheetController::class, 'create'])->whereNumber('period')->name('store');
        Route::get('{sheet}', [MonthlyRateSheetController::class, 'show'])->whereNumber('sheet')->name('show');
        Route::put('{sheet}', [MonthlyRateSheetController::class, 'update'])->whereNumber('sheet')->name('update');
        Route::patch('{sheet}/approve', [MonthlyRateSheetController::class, 'approve'])->whereNumber('sheet')->name('approve');
        Route::patch('{sheet}/lock', [MonthlyRateSheetController::class, 'lock'])->whereNumber('sheet')->name('lock');
    });
    Route::prefix('reporting/snapshots')->name('reporting.snapshots.')->group(function () {
        Route::get('/', [MonthlyReportSnapshotController::class, 'index'])->name('index');
        Route::post('list', [MonthlyReportSnapshotController::class, 'listAjax'])->name('list.ajax');
        Route::post('periods/{period}', [MonthlyReportSnapshotController::class, 'store'])
            ->whereNumber('period')
            ->name('store');
        Route::post('{snapshot}/table', [MonthlyReportSnapshotController::class, 'tableAjax'])
            ->whereNumber('snapshot')
            ->name('table.ajax');
        Route::get('{snapshot}', [MonthlyReportSnapshotController::class, 'show'])
            ->whereNumber('snapshot')
            ->name('show');
    });
    Route::get('reporting/stock-valuation', [StockValuationController::class, 'index'])
        ->name('reporting.stock-valuation.index');
    Route::post('reporting/stock-valuation/list', [StockValuationController::class, 'listAjax'])
        ->name('reporting.stock-valuation.list.ajax');
    Route::get('reporting/monthly-purchase', [MonthlyPurchaseReportController::class, 'index'])
        ->name('reporting.monthly-purchase.index');
    Route::post('reporting/monthly-purchase/lines', [MonthlyPurchaseReportController::class, 'linesAjax'])
        ->name('reporting.monthly-purchase.lines.ajax');
    Route::post('reporting/monthly-purchase/returns', [MonthlyPurchaseReportController::class, 'returnsAjax'])
        ->name('reporting.monthly-purchase.returns.ajax');
    Route::post('reporting/monthly-purchase/payments', [MonthlyPurchaseReportController::class, 'paymentsAjax'])
        ->name('reporting.monthly-purchase.payments.ajax');
    Route::get('reporting/monthly-stock', [MonthlyStockReportController::class, 'index'])
        ->name('reporting.monthly-stock.index');
    Route::post('reporting/monthly-stock/list', [MonthlyStockReportController::class, 'listAjax'])
        ->name('reporting.monthly-stock.list.ajax');
    Route::get('reporting/monthly-part-production', [MonthlyPartProductionReportController::class, 'index'])
        ->name('reporting.monthly-part-production.index');
    Route::post('reporting/monthly-part-production/list', [MonthlyPartProductionReportController::class, 'listAjax'])
        ->name('reporting.monthly-part-production.list.ajax');
    Route::get('reporting/monthly-assembly', [MonthlyAssemblyReportController::class, 'index'])
        ->name('reporting.monthly-assembly.index');
    Route::post('reporting/monthly-assembly/list', [MonthlyAssemblyReportController::class, 'listAjax'])
        ->name('reporting.monthly-assembly.list.ajax');
    Route::prefix('reporting/cost-sheets')->name('reporting.cost-sheets.')
        ->controller(AssemblyCostSheetReportController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('list', 'listAjax')->name('list.ajax');
            Route::get('{productAssembly}', 'show')->whereNumber('productAssembly')->name('show');
        });
    Route::get('reporting/monthly-sales', [MonthlySalesReportController::class, 'index'])
        ->name('reporting.monthly-sales.index');
    Route::post('reporting/monthly-sales/list', [MonthlySalesReportController::class, 'listAjax'])
        ->name('reporting.monthly-sales.list.ajax');
    Route::post('reporting/monthly-sales/lines', [MonthlySalesReportController::class, 'linesAjax'])
        ->name('reporting.monthly-sales.lines.ajax');
    Route::post('reporting/monthly-sales/returns', [MonthlySalesReportController::class, 'returnsAjax'])
        ->name('reporting.monthly-sales.returns.ajax');
    Route::post('reporting/monthly-sales/receipts', [MonthlySalesReportController::class, 'receiptsAjax'])
        ->name('reporting.monthly-sales.receipts.ajax');
    Route::prefix('reporting/periods')->name('reporting.periods.')->group(function () {
        Route::get('/', [ReportingPeriodController::class, 'index'])->name('index');
        Route::post('list', [ReportingPeriodController::class, 'listAjax'])->name('list.ajax');
        Route::post('/', [ReportingPeriodController::class, 'store'])->name('store');
        Route::patch('{period}/close', [ReportingPeriodController::class, 'close'])->whereNumber('period')->name('close');
    });
    Route::patch('reporting/periods/{period}/reopen', [ReportingPeriodController::class, 'reopen'])
        ->whereNumber('period')
        ->name('reporting.period-reopen.reopen');

    Route::prefix('supplier')->name('supplier.')->group(function () {
        Route::get('suppliers', [SupplierController::class, 'index'])->name('index');
        Route::get('suppliers/create-modal', [SupplierController::class, 'createModal'])->name('createModal');
        Route::post('suppliers/list', [SupplierController::class, 'listAjax'])->name('list.ajax');
        Route::post('suppliers', [SupplierController::class, 'store'])->name('store');
        Route::get('suppliers/edit/{supplier}', [SupplierController::class, 'editModal'])->whereNumber('supplier')->name('edit');
        Route::put('suppliers/{supplier}', [SupplierController::class, 'update'])->name('update');
        Route::get('suppliers/{supplier}', [SupplierController::class, 'show'])->name('show');
        Route::delete('suppliers/{supplier}', [SupplierController::class, 'destroy'])->name('destroy');
        Route::get('suppliers/select2/type', [SupplierController::class, 'select2'])->name('select2');
    });

    Route::prefix('customer')->name('customer.')->group(function () {
        Route::get('customers', [CustomerController::class, 'index'])->name('index');
        Route::get('customers/create-modal', [CustomerController::class, 'createModal'])->name('createModal');
        Route::post('customers/list', [CustomerController::class, 'listAjax'])->name('list.ajax');
        Route::post('customers', [CustomerController::class, 'store'])->name('store');
        Route::get('customers/edit/{customer}', [CustomerController::class, 'editModal'])->whereNumber('customer')->name('edit');
        Route::put('customers/{customer}', [CustomerController::class, 'update'])->name('update');
        Route::get('customers/{customer}', [CustomerController::class, 'show'])->name('show');
        Route::delete('customers/{customer}', [CustomerController::class, 'destroy'])->name('destroy');
        Route::get('customers/select2/type', [CustomerController::class, 'select2'])->name('select2');
    });

    Route::prefix('payment-types')->name('paymentTypes.')->group(function () {
        Route::get('/', [PaymentTypeController::class, 'index'])->name('index');
        Route::get('create', [PaymentTypeController::class, 'createModal'])->name('create');
        Route::post('list', [PaymentTypeController::class, 'listAjax'])->name('list.ajax');
        Route::post('/', [PaymentTypeController::class, 'store'])->name('store');
        Route::get('select2', [PaymentTypeController::class, 'select2'])->name('select2');
        Route::get('{paymentType}/edit', [PaymentTypeController::class, 'editModal'])->whereNumber('paymentType')->name('edit');
        Route::put('{paymentType}', [PaymentTypeController::class, 'update'])->name('update');
        Route::delete('{paymentType}', [PaymentTypeController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('company-settings')->name('company_setting.')->group(function () {
        Route::get('/', [CompanySettingController::class, 'index'])->name('index');
        Route::get('create', [CompanySettingController::class, 'create'])->name('create');
        Route::post('list', [CompanySettingController::class, 'listAjax'])->name('list.ajax');
        Route::post('/', [CompanySettingController::class, 'store'])->name('store');
        Route::get('{companySetting}/edit', [CompanySettingController::class, 'edit'])->name('edit');
        Route::put('{companySetting}', [CompanySettingController::class, 'update'])->name('update');
        Route::delete('{companySetting}', [CompanySettingController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('fiscal-years')->name('fiscal-years.')->group(function () {
        Route::get('/', [FiscalYearController::class, 'index'])->name('index');
        Route::post('list/ajax', [FiscalYearController::class, 'listAjax'])->name('list.ajax');
        Route::get('create/modal', [FiscalYearController::class, 'createModal'])->name('createModal');
        Route::post('/', [FiscalYearController::class, 'store'])->name('store');
        Route::get('{fiscalYear}/edit/modal', [FiscalYearController::class, 'editModal'])->name('editModal');
        Route::post('{fiscalYear}', [FiscalYearController::class, 'update'])->name('update');
        Route::delete('{fiscalYear}', [FiscalYearController::class, 'destroy'])->name('destroy');
        Route::get('select2', [FiscalYearController::class, 'select2'])->name('select2');
    });

    Route::prefix('account-types')->name('account-types.')->group(function () {
        Route::get('/', [AccountTypeController::class, 'index'])->name('index');
        Route::post('list/ajax', [AccountTypeController::class, 'listAjax'])->name('list.ajax');
        Route::get('create/modal', [AccountTypeController::class, 'createModal'])->name('createModal');
        Route::post('/', [AccountTypeController::class, 'store'])->name('store');
        Route::get('{type}/edit/modal', [AccountTypeController::class, 'editModal'])->name('editModal');
        Route::post('{type}', [AccountTypeController::class, 'update'])->name('update');
        Route::delete('{type}', [AccountTypeController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('accounts')->name('accounts.')->group(function () {
        Route::get('/', [AccountController::class, 'index'])->name('index');
        Route::post('list/ajax', [AccountController::class, 'listAjax'])->name('list.ajax');
        Route::get('create/modal', [AccountController::class, 'createModal'])->name('createModal');
        Route::post('/', [AccountController::class, 'store'])->name('store');
        Route::get('{account}/edit/modal', [AccountController::class, 'editModal'])->name('editModal');
        Route::post('{account}', [AccountController::class, 'update'])->name('update');
        Route::delete('{account}', [AccountController::class, 'destroy'])->name('destroy');
        Route::get('{account}/balance', [AccountController::class, 'balance'])->name('balance');
    });

    Route::prefix('branch-accounts')->name('branch-accounts.')->group(function () {
        Route::get('/', [BranchAccountController::class, 'index'])->name('index');
        Route::post('assign', [BranchAccountController::class, 'assign'])->name('assign');
        Route::get('{branch}/accounts', [BranchAccountController::class, 'assignedAccounts'])->name('assigned');
    });

    Route::prefix('finance/account-mappings')->name('finance.account-mappings.')->group(function () {
        Route::get('/', [FinanceAccountMappingController::class, 'index'])->name('index');
        Route::get('branches/{branch}', [FinanceAccountMappingController::class, 'branchData'])->whereNumber('branch')->name('branch-data');
        Route::put('company', [FinanceAccountMappingController::class, 'updateCompany'])->name('company.update');
        Route::put('branches/{branch}', [FinanceAccountMappingController::class, 'updateBranch'])
            ->whereNumber('branch')
            ->name('branch.update');
    });

    Route::prefix('finance/opening-balances')->name('finance.opening-balances.')->group(function () {
        Route::get('/', [FinanceOpeningBalanceController::class, 'index'])->name('index');
        Route::post('list', [FinanceOpeningBalanceController::class, 'listAjax'])->name('list.ajax');
        Route::get('create', [FinanceOpeningBalanceController::class, 'create'])->name('create');
        Route::post('/', [FinanceOpeningBalanceController::class, 'store'])->name('store');
        Route::get('fiscal-years/{fiscalYear}/branches/{branch}', [FinanceOpeningBalanceController::class, 'show'])
            ->whereNumber(['fiscalYear', 'branch'])
            ->name('show');
        Route::get('fiscal-years/{fiscalYear}/branches/{branch}/edit', [FinanceOpeningBalanceController::class, 'edit'])
            ->whereNumber(['fiscalYear', 'branch'])
            ->name('edit');
        Route::put('fiscal-years/{fiscalYear}/branches/{branch}', [FinanceOpeningBalanceController::class, 'update'])
            ->whereNumber(['fiscalYear', 'branch'])
            ->name('update');
        Route::patch('fiscal-years/{fiscalYear}/branches/{branch}/post', [FinanceOpeningBalanceController::class, 'post'])
            ->whereNumber(['fiscalYear', 'branch'])
            ->name('post');
    });

    Route::prefix('finance/cash-bank-book')->name('finance.cash-bank-book.')->group(function () {
        Route::get('/', [CashBankBookController::class, 'index'])->name('index');
        Route::post('list', [CashBankBookController::class, 'listAjax'])->name('list.ajax');
        Route::post('summary', [CashBankBookController::class, 'summary'])->name('summary');
        Route::get('accounts/select2', [CashBankBookController::class, 'accountSelect2'])->name('accounts.select2');
    });
    Route::prefix('finance/cash-bank-transfers')->name('finance.cash-bank-transfers.')->group(function () {
        Route::get('/', [CashBankTransferController::class, 'index'])->name('index');
        Route::post('list', [CashBankTransferController::class, 'listAjax'])->name('list.ajax');
        Route::get('create', [CashBankTransferController::class, 'create'])->name('create');
        Route::get('branches/{branch}/accounts', [CashBankTransferController::class, 'accountsForBranch'])
            ->whereNumber('branch')
            ->name('branch-accounts');
        Route::post('/', [CashBankTransferController::class, 'store'])->name('store');
        Route::patch('{transfer}/post', [CashBankTransferController::class, 'post'])->whereNumber('transfer')->name('post');
        Route::get('{transfer}', [CashBankTransferController::class, 'show'])->whereNumber('transfer')->name('show');
    });

    Route::prefix('finance/expenses')->name('finance.expenses.')->group(function () {
        Route::get('/', [ExpenseController::class, 'index'])->name('index');
        Route::post('list', [ExpenseController::class, 'listAjax'])->name('list.ajax');
        Route::get('create', [ExpenseController::class, 'create'])->name('create');
        Route::get('branches/{branch}/options', [ExpenseController::class, 'branchOptions'])
            ->whereNumber('branch')
            ->name('branch-options');
        Route::post('/', [ExpenseController::class, 'store'])->name('store');
        Route::patch('{expense}/post', [ExpenseController::class, 'post'])
            ->whereNumber('expense')
            ->name('post');
        Route::patch('{expense}/void', [ExpenseController::class, 'void'])
            ->whereNumber('expense')
            ->name('void');
        Route::get('{expense}', [ExpenseController::class, 'show'])
            ->whereNumber('expense')
            ->name('show');
    });

    Route::prefix('finance/expense-categories')->name('finance.expense-categories.')->group(function () {
        Route::get('/', [ExpenseCategoryController::class, 'index'])->name('index');
        Route::post('list', [ExpenseCategoryController::class, 'listAjax'])->name('list.ajax');
        Route::get('create-modal', [ExpenseCategoryController::class, 'createModal'])->name('createModal');
        Route::post('/', [ExpenseCategoryController::class, 'store'])->name('store');
        Route::get('{expenseCategory}/edit-modal', [ExpenseCategoryController::class, 'editModal'])
            ->whereNumber('expenseCategory')
            ->name('editModal');
        Route::put('{expenseCategory}', [ExpenseCategoryController::class, 'update'])
            ->whereNumber('expenseCategory')
            ->name('update');
        Route::delete('{expenseCategory}', [ExpenseCategoryController::class, 'destroy'])
            ->whereNumber('expenseCategory')
            ->name('destroy');
    });

    Route::prefix('finance/capital-investments')->name('finance.capital-investments.')->group(function () {
        Route::get('/', [CapitalInvestmentController::class, 'index'])->name('index');
        Route::post('list', [CapitalInvestmentController::class, 'listAjax'])->name('list.ajax');
        Route::get('create', [CapitalInvestmentController::class, 'create'])->name('create');
        Route::get('branches/{branch}/accounts', [CapitalInvestmentController::class, 'branchAccounts'])
            ->whereNumber('branch')
            ->name('branch-accounts');
        Route::post('/', [CapitalInvestmentController::class, 'store'])->name('store');
        Route::patch('{investment}/post', [CapitalInvestmentController::class, 'post'])->whereNumber('investment')->name('post');
        Route::patch('{investment}/void', [CapitalInvestmentController::class, 'void'])->whereNumber('investment')->name('void');
        Route::get('{investment}', [CapitalInvestmentController::class, 'show'])->whereNumber('investment')->name('show');
    });
    Route::prefix('finance/capital-withdrawals')->name('finance.capital-withdrawals.')->group(function () {
        Route::get('/', [CapitalWithdrawalController::class, 'index'])->name('index');
        Route::post('list', [CapitalWithdrawalController::class, 'listAjax'])->name('list.ajax');
        Route::get('create', [CapitalWithdrawalController::class, 'create'])->name('create');
        Route::get('branches/{branch}/accounts', [CapitalWithdrawalController::class, 'branchAccounts'])
            ->whereNumber('branch')
            ->name('branch-accounts');
        Route::post('/', [CapitalWithdrawalController::class, 'store'])->name('store');
        Route::patch('{withdrawal}/post', [CapitalWithdrawalController::class, 'post'])->whereNumber('withdrawal')->name('post');
        Route::patch('{withdrawal}/void', [CapitalWithdrawalController::class, 'void'])->whereNumber('withdrawal')->name('void');
        Route::get('{withdrawal}', [CapitalWithdrawalController::class, 'show'])->whereNumber('withdrawal')->name('show');
    });

    Route::prefix('finance/loan-receipts')->name('finance.loan-receipts.')->group(function () {
        Route::get('/', [LoanReceiptController::class, 'index'])->name('index');
        Route::post('list', [LoanReceiptController::class, 'listAjax'])->name('list.ajax');
        Route::get('create', [LoanReceiptController::class, 'create'])->name('create');
        Route::get('branches/{branch}/accounts', [LoanReceiptController::class, 'branchAccounts'])
            ->whereNumber('branch')
            ->name('branch-accounts');
        Route::post('/', [LoanReceiptController::class, 'store'])->name('store');
        Route::patch('{loan}/post', [LoanReceiptController::class, 'post'])->whereNumber('loan')->name('post');
        Route::patch('{loan}/void', [LoanReceiptController::class, 'void'])->whereNumber('loan')->name('void');
        Route::get('{loan}', [LoanReceiptController::class, 'show'])->whereNumber('loan')->name('show');
    });
    Route::prefix('finance/loan-repayments')->name('finance.loan-repayments.')->group(function () {
        Route::get('/', [LoanRepaymentController::class, 'index'])->name('index');
        Route::post('list', [LoanRepaymentController::class, 'listAjax'])->name('list.ajax');
        Route::get('create', [LoanRepaymentController::class, 'create'])->name('create');
        Route::get('receipt/{receipt}/due', [LoanRepaymentController::class, 'due'])->whereNumber('receipt')->name('due');
        Route::post('/', [LoanRepaymentController::class, 'store'])->name('store');
        Route::patch('{repayment}/post', [LoanRepaymentController::class, 'post'])->whereNumber('repayment')->name('post');
        Route::get('{repayment}', [LoanRepaymentController::class, 'show'])->whereNumber('repayment')->name('show');
    });

    Route::prefix('finance/journals')->name('finance.journals.')->group(function () {
        Route::get('/', [JournalController::class, 'index'])->name('index');
        Route::post('list', [JournalController::class, 'listAjax'])->name('list.ajax');
        Route::patch('{journal}/approve', [JournalController::class, 'approve'])->whereNumber('journal')->name('approve');
        Route::patch('{journal}/post', [JournalController::class, 'post'])->whereNumber('journal')->name('post');
        Route::patch('{journal}/void', [JournalController::class, 'void'])->whereNumber('journal')->name('void');
        Route::post('{journal}/reversal', [JournalController::class, 'reverse'])->whereNumber('journal')->name('reverse');
        Route::get('{journal}', [JournalController::class, 'show'])->whereNumber('journal')->name('show');
    });

    Route::prefix('finance/account-ledger')->name('finance.account-ledger.')->group(function () {
        Route::get('/', [AccountLedgerController::class, 'index'])->name('index');
        Route::post('list', [AccountLedgerController::class, 'listAjax'])->name('list.ajax');
        Route::post('summary', [AccountLedgerController::class, 'summary'])->name('summary');
        Route::get('accounts/select2', [AccountLedgerController::class, 'accountSelect2'])->name('accounts.select2');
    });
    Route::prefix('finance/trial-balance')->name('finance.trial-balance.')->group(function () {
        Route::get('/', [TrialBalanceController::class, 'index'])->name('index');
        Route::post('list', [TrialBalanceController::class, 'listAjax'])->name('list.ajax');
        Route::post('summary', [TrialBalanceController::class, 'summary'])->name('summary');
    });
    Route::prefix('finance/fiscal-year-closings')->name('finance.fiscal-year-closings.')->group(function () {
        Route::get('/', [FiscalYearClosingController::class, 'index'])->name('index');
        Route::post('list', [FiscalYearClosingController::class, 'listAjax'])->name('list.ajax');
        Route::get('create', [FiscalYearClosingController::class, 'create'])->name('create');
        Route::get('branches/{branch}/accounts', [FiscalYearClosingController::class, 'branchAccounts'])
            ->whereNumber('branch')
            ->name('branch-accounts');
        Route::get(
            'fiscal-years/{fiscalYear}/branches/{branch}/drawings/{drawingsAccount}/balance',
            [FiscalYearClosingController::class, 'balance'],
        )
            ->whereNumber(['fiscalYear', 'branch', 'drawingsAccount'])
            ->name('balance');
        Route::post('/', [FiscalYearClosingController::class, 'store'])->name('store');
        Route::patch('{closing}/post', [FiscalYearClosingController::class, 'post'])->whereNumber('closing')->name('post');
        Route::patch('{closing}/void', [FiscalYearClosingController::class, 'void'])->whereNumber('closing')->name('void');
        Route::get('{closing}', [FiscalYearClosingController::class, 'show'])->whereNumber('closing')->name('show');
    });

    Route::prefix('purchase/payments')->name('purchase.payments.')->group(function () {
        Route::get('/', [PurchasePaymentController::class, 'index'])->name('index');
        Route::post('list', [PurchasePaymentController::class, 'listAjax'])->name('list.ajax');
        Route::get('create', [PurchasePaymentController::class, 'create'])->name('create');
        Route::post('/', [PurchasePaymentController::class, 'store'])->name('store');
        Route::get('receipt/{receipt}/due', [PurchasePaymentController::class, 'due'])->whereNumber('receipt')->name('due');
        Route::patch('{payment}/post', [PurchasePaymentController::class, 'post'])->whereNumber('payment')->name('post');
        Route::patch('{payment}/void', [PurchasePaymentController::class, 'void'])->whereNumber('payment')->name('void');
        Route::post('{payment}/reversal', [PurchasePaymentController::class, 'reverse'])->whereNumber('payment')->name('reverse');
        Route::get('{payment}', [PurchasePaymentController::class, 'show'])->whereNumber('payment')->name('show');
    });
    Route::prefix('purchase/supplier-dues')->name('purchase.supplier-dues.')->group(function () {
        Route::get('/', [SupplierDueSummaryController::class, 'index'])->name('index');
        Route::post('list', [SupplierDueSummaryController::class, 'listAjax'])->name('list.ajax');
    });
    Route::prefix('purchase/price-history')->name('purchase.price-history.')->group(function () {
        Route::get('/', [PurchasePriceHistoryController::class, 'index'])->name('index');
        Route::post('list', [PurchasePriceHistoryController::class, 'listAjax'])->name('list.ajax');
    });
});
