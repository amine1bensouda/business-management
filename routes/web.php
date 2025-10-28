<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\SalaryController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AdvancedReportController;
use App\Http\Controllers\AdvancedSearchController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProductCategoryController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\TaxRateController;
use App\Http\Controllers\DiscountController;
use App\Http\Controllers\ProjectController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Routes d'authentification
Auth::routes();

// Route racine - redirige vers login ou dashboard selon l'état de connexion
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    } else {
        return redirect()->route('login');
    }
});

// Routes protégées par authentification
Route::middleware(['auth'])->group(function () {
    // Route principale - Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Route de test pour le contraste
    Route::get('/test-contrast', function () {
        return view('test-contrast');
    })->name('test.contrast');
    
    // Tableau de bord avancé
    Route::get('/dashboard/advanced', [App\Http\Controllers\AdvancedDashboardController::class, 'index'])->name('dashboard.advanced');
    Route::get('/dashboard/export/pdf', [App\Http\Controllers\AdvancedDashboardController::class, 'exportPdf'])->name('exports.dashboard.pdf');
    Route::get('/dashboard/export/excel', [App\Http\Controllers\AdvancedDashboardController::class, 'exportExcel'])->name('exports.dashboard.excel');
    
    // Notifications
    Route::get('/notifications', [App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/mark-all-read', [App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
    Route::delete('/notifications/{notification}', [App\Http\Controllers\NotificationController::class, 'destroy'])->name('notifications.destroy');
    Route::delete('/notifications/delete-read', [App\Http\Controllers\NotificationController::class, 'deleteRead'])->name('notifications.delete-read');
    Route::get('/notifications/unread-count', [App\Http\Controllers\NotificationController::class, 'getUnreadCount'])->name('notifications.unread-count');
    
    // Route /home qui redirige vers le dashboard
    Route::get('/home', function () {
        return redirect()->route('dashboard');
    });

    // Routes pour les clients
    Route::resource('clients', ClientController::class);

    // Routes pour les produits
    Route::resource('products', ProductController::class);
    Route::post('products/{product}/toggle-status', [ProductController::class, 'toggleStatus'])->name('products.toggle-status');
    Route::post('products/{product}/update-stock', [ProductController::class, 'updateStock'])->name('products.update-stock');
    Route::post('products/bulk-action', [ProductController::class, 'bulkAction'])->name('products.bulk-action');
    Route::post('products/import', [ProductController::class, 'import'])->name('products.import');
    Route::get('products/export', [ProductController::class, 'export'])->name('products.export');
    Route::get('products/{product}/generate-barcode', [ProductController::class, 'generateBarcode'])->name('products.generate-barcode');
    Route::get('products/{product}/history', function(\App\Models\Product $product) {
        $product->load('history.user');
        return view('products.history', compact('product'));
    })->name('products.history');
    Route::get('products-statistics', [ProductController::class, 'statistics'])->name('products.statistics');
    Route::get('products/statistics/view', function() {
        $stats = [
            'total' => \App\Models\Product::count(),
            'active' => \App\Models\Product::where('is_active', true)->count(),
            'low_stock' => \App\Models\Product::lowStock()->count(),
            'out_of_stock' => \App\Models\Product::where('stock_quantity', 0)->count(),
            'total_value' => \App\Models\Product::sum(\DB::raw('price * stock_quantity')),
            'total_cost' => \App\Models\Product::sum(\DB::raw('cost_price * stock_quantity')),
        ];
        return view('products.statistics', compact('stats'));
    })->name('products.statistics.view');

    // Routes pour les catégories de produits
    Route::resource('product-categories', ProductCategoryController::class);
    Route::post('product-categories/{productCategory}/toggle-status', [ProductCategoryController::class, 'toggleStatus'])->name('product-categories.toggle-status');
    Route::post('product-categories/bulk-action', [ProductCategoryController::class, 'bulkAction'])->name('product-categories.bulk-action');
    Route::get('product-categories/api/active', [ProductCategoryController::class, 'apiIndex'])->name('product-categories.api.active');

    // Routes pour les règles de prix
    Route::resource('pricing-rules', App\Http\Controllers\PricingRuleController::class);
    Route::post('pricing-rules/{pricingRule}/toggle-status', [App\Http\Controllers\PricingRuleController::class, 'toggleStatus'])->name('pricing-rules.toggle-status');
    Route::post('pricing-rules/{pricingRule}/test', [App\Http\Controllers\PricingRuleController::class, 'test'])->name('pricing-rules.test');

    // Routes pour les devis
    Route::resource('quotes', QuoteController::class);
    Route::post('quotes/{quote}/change-status', [QuoteController::class, 'changeStatus'])->name('quotes.change-status');
    Route::get('quotes/{quote}/convert-to-invoice', [QuoteController::class, 'convertToInvoice'])->name('quotes.convert-to-invoice');
    Route::post('quotes/bulk-action', [QuoteController::class, 'bulkAction'])->name('quotes.bulk-action');
    Route::post('quotes/import', [QuoteController::class, 'import'])->name('quotes.import');

    // Routes pour les factures
    Route::resource('invoices', InvoiceController::class);
    Route::post('invoices/{invoice}/change-status', [InvoiceController::class, 'changeStatus'])->name('invoices.change-status');
    Route::post('invoices/{invoice}/mark-as-paid', [InvoiceController::class, 'markAsPaid'])->name('invoices.mark-as-paid');
    Route::post('invoices/bulk-action', [InvoiceController::class, 'bulkAction'])->name('invoices.bulk-action');
    Route::post('invoices/import', [InvoiceController::class, 'import'])->name('invoices.import');

    // Routes pour les commandes
    Route::resource('orders', OrderController::class);
    Route::post('orders/{order}/change-status', [OrderController::class, 'changeStatus'])->name('orders.change-status');
    Route::post('orders/{order}/mark-as-completed', [OrderController::class, 'markAsCompleted'])->name('orders.mark-as-completed');
    Route::post('orders/bulk-action', [OrderController::class, 'bulkAction'])->name('orders.bulk-action');
    Route::post('orders/import', [OrderController::class, 'import'])->name('orders.import');

    // Routes pour les livraisons
    Route::resource('deliveries', DeliveryController::class);
    Route::post('deliveries/{delivery}/change-status', [DeliveryController::class, 'changeStatus'])->name('deliveries.change-status');
    Route::post('deliveries/{delivery}/mark-as-delivered', [DeliveryController::class, 'markAsDelivered'])->name('deliveries.mark-as-delivered');
    Route::post('deliveries/bulk-action', [DeliveryController::class, 'bulkAction'])->name('deliveries.bulk-action');
    Route::post('deliveries/import', [DeliveryController::class, 'import'])->name('deliveries.import');

    // Routes pour les employés
    Route::resource('employees', EmployeeController::class);
    Route::post('employees/{employee}/change-status', [EmployeeController::class, 'changeStatus'])->name('employees.change-status');

    // Routes pour les salaires
    Route::resource('salaries', SalaryController::class);

    // Routes pour les paiements
    Route::resource('payments', PaymentController::class);

    // Routes pour les fournisseurs
    Route::resource('suppliers', SupplierController::class);
    Route::post('suppliers/{supplier}/toggle-status', [SupplierController::class, 'toggleStatus'])->name('suppliers.toggle-status');
    Route::post('suppliers/bulk-action', [SupplierController::class, 'bulkAction'])->name('suppliers.bulk-action');
    Route::get('suppliers/export', [SupplierController::class, 'export'])->name('suppliers.export');
    Route::get('suppliers/api/active', [SupplierController::class, 'apiIndex'])->name('suppliers.api.active');

    // Routes pour les projets
    Route::resource('projects', ProjectController::class);
    Route::post('projects/{project}/change-status', [ProjectController::class, 'changeStatus'])->name('projects.change-status');
    Route::post('projects/{project}/add-team-member', [ProjectController::class, 'addTeamMember'])->name('projects.add-team-member');
    Route::delete('projects/{project}/remove-team-member/{teamMemberId}', [ProjectController::class, 'removeTeamMember'])->name('projects.remove-team-member');
    Route::post('projects/bulk-action', [ProjectController::class, 'bulkAction'])->name('projects.bulk-action');
    Route::get('projects/export/pdf', [ProjectController::class, 'exportPdf'])->name('projects.export.pdf');
    Route::get('projects/api/active', [ProjectController::class, 'apiIndex'])->name('projects.api.active');

    // Routes pour les tâches de projet
    Route::resource('projects.tasks', ProjectTaskController::class);
    Route::post('projects/{project}/tasks/{task}/change-status', [ProjectTaskController::class, 'changeStatus'])->name('projects.tasks.change-status');
    Route::post('projects/{project}/tasks/{task}/add-comment', [ProjectTaskController::class, 'addComment'])->name('projects.tasks.add-comment');
    Route::post('projects/{project}/tasks/bulk-action', [ProjectTaskController::class, 'bulkAction'])->name('projects.tasks.bulk-action');
    Route::get('projects/{project}/tasks/api/active', [ProjectTaskController::class, 'apiIndex'])->name('projects.tasks.api.active');

    // Routes pour les exports
    Route::prefix('exports')->name('exports.')->group(function () {
        // Exports PDF
        Route::get('clients/pdf', [App\Http\Controllers\ExportController::class, 'clientsPdf'])->name('clients.pdf');
        Route::get('products/pdf', [App\Http\Controllers\ExportController::class, 'productsPdf'])->name('products.pdf');
        Route::get('quotes/pdf', [App\Http\Controllers\ExportController::class, 'quotesPdf'])->name('quotes.pdf');
        Route::get('invoices/pdf', [App\Http\Controllers\ExportController::class, 'invoicesPdf'])->name('invoices.pdf');
        Route::get('orders/pdf', [App\Http\Controllers\ExportController::class, 'ordersPdf'])->name('orders.pdf');
        Route::get('deliveries/pdf', [App\Http\Controllers\ExportController::class, 'deliveriesPdf'])->name('deliveries.pdf');
        Route::get('employees/pdf', [App\Http\Controllers\ExportController::class, 'employeesPdf'])->name('employees.pdf');
        Route::get('salaries/pdf', [App\Http\Controllers\ExportController::class, 'salariesPdf'])->name('salaries.pdf');
        Route::get('payments/pdf', [App\Http\Controllers\ExportController::class, 'paymentsPdf'])->name('payments.pdf');
        
        // Exports Excel
        Route::get('clients/excel', [App\Http\Controllers\ExportController::class, 'clientsExcel'])->name('clients.excel');
        Route::get('products/excel', [App\Http\Controllers\ExportController::class, 'productsExcel'])->name('products.excel');
        Route::get('quotes/excel', [App\Http\Controllers\ExportController::class, 'quotesExcel'])->name('quotes.excel');
        Route::get('invoices/excel', [App\Http\Controllers\ExportController::class, 'invoicesExcel'])->name('invoices.excel');
        Route::get('orders/excel', [App\Http\Controllers\ExportController::class, 'ordersExcel'])->name('orders.excel');
        Route::get('deliveries/excel', [App\Http\Controllers\ExportController::class, 'deliveriesExcel'])->name('deliveries.excel');
        Route::get('employees/excel', [App\Http\Controllers\ExportController::class, 'employeesExcel'])->name('employees.excel');
        Route::get('salaries/excel', [App\Http\Controllers\ExportController::class, 'salariesExcel'])->name('salaries.excel');
        Route::get('payments/excel', [App\Http\Controllers\ExportController::class, 'paymentsExcel'])->name('payments.excel');
        
    // Exports individuels
    Route::get('quote/{quote}/pdf', [App\Http\Controllers\ExportController::class, 'quotePdf'])->name('quote.pdf');
    Route::get('invoice/{invoice}/pdf', [App\Http\Controllers\ExportController::class, 'invoicePdf'])->name('invoice.pdf');
    Route::get('order/{order}/pdf', [App\Http\Controllers\ExportController::class, 'orderPdf'])->name('order.pdf');
    
    // Rapports avancés
    Route::prefix('advanced-reports')->name('advanced-reports.')->group(function () {
        Route::get('product-profitability', [AdvancedReportController::class, 'productProfitability'])->name('product-profitability');
        Route::get('client-analysis', [AdvancedReportController::class, 'clientAnalysis'])->name('client-analysis');
        Route::get('sales-performance', [AdvancedReportController::class, 'salesPerformance'])->name('sales-performance');
    });
    
    // Recherche avancée
    Route::get('advanced-search', [AdvancedSearchController::class, 'globalSearch'])->name('advanced-search');
    
    // Administration - routes déplacées dans routes/admin.php

    // Routes pour les statistiques
    Route::prefix('statistics')->name('statistics.')->group(function () {
        Route::get('/', [App\Http\Controllers\StatisticsController::class, 'dashboard'])->name('dashboard');
        Route::get('clients', [App\Http\Controllers\StatisticsController::class, 'clients'])->name('clients');
        Route::get('products', [App\Http\Controllers\StatisticsController::class, 'products'])->name('products');
        Route::get('sales', [App\Http\Controllers\StatisticsController::class, 'sales'])->name('sales');
        Route::get('financial', [App\Http\Controllers\StatisticsController::class, 'financial'])->name('financial');
        Route::get('employees', [App\Http\Controllers\StatisticsController::class, 'employees'])->name('employees');
    });

    // Routes pour la gestion des stocks
    Route::prefix('stock')->name('stock.')->group(function () {
        Route::get('/', [App\Http\Controllers\StockController::class, 'index'])->name('index');
        Route::get('history/{product}', [App\Http\Controllers\StockController::class, 'history'])->name('history');
        Route::post('adjust/{product}', [App\Http\Controllers\StockController::class, 'adjust'])->name('adjust');
        Route::get('inventory', [App\Http\Controllers\StockController::class, 'inventory'])->name('inventory');
        Route::post('inventory', [App\Http\Controllers\StockController::class, 'inventory'])->name('inventory.store');
        Route::get('alerts', [App\Http\Controllers\StockController::class, 'alerts'])->name('alerts');
        Route::get('reports', [App\Http\Controllers\StockController::class, 'reports'])->name('reports');
    });

    // Routes pour les rapports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('sales', [App\Http\Controllers\ReportController::class, 'sales'])->name('sales');
        Route::get('financial', [App\Http\Controllers\ReportController::class, 'financial'])->name('financial');
        Route::get('inventory', [App\Http\Controllers\ReportController::class, 'inventory'])->name('inventory');
        Route::get('clients', [App\Http\Controllers\ReportController::class, 'clients'])->name('clients');
        Route::get('employees', [App\Http\Controllers\ReportController::class, 'employees'])->name('employees');
    });

    // Routes pour les sauvegardes
    Route::prefix('backup')->name('backup.')->group(function () {
        Route::get('/', [App\Http\Controllers\BackupController::class, 'index'])->name('index');
        Route::post('create', [App\Http\Controllers\BackupController::class, 'create'])->name('create');
        Route::get('download/{filename}', [App\Http\Controllers\BackupController::class, 'download'])->name('download');
        Route::post('restore/{filename}', [App\Http\Controllers\BackupController::class, 'restore'])->name('restore');
        Route::delete('destroy/{filename}', [App\Http\Controllers\BackupController::class, 'destroy'])->name('destroy');
        Route::get('export-json', [App\Http\Controllers\BackupController::class, 'exportJson'])->name('export-json');
        Route::post('import-json', [App\Http\Controllers\BackupController::class, 'importJson'])->name('import-json');
    });

    // Routes pour le profil utilisateur - déplacées dans routes/profile.php

    // Routes pour les paramètres - déplacées dans routes/settings.php
}); // Fermeture du groupe middleware auth
}); // Fermeture du groupe middleware auth principal
