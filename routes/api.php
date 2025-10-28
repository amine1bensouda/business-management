<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\QuoteController;
use App\Http\Controllers\Api\InvoiceController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\DeliveryController;
use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\PaymentController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Public routes
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth routes
    Route::prefix('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me', [AuthController::class, 'me']);
        Route::post('refresh', [AuthController::class, 'refresh']);
    });

    // API Resources with unique names
    Route::apiResource('clients', ClientController::class)->names('api.clients');
    Route::get('clients/{client}/statistics', [ClientController::class, 'statistics']);
    
    Route::apiResource('products', ProductController::class)->names('api.products');
    Route::post('products/{product}/toggle-status', [ProductController::class, 'toggleStatus']);
    Route::post('products/{product}/update-stock', [ProductController::class, 'updateStock']);
    Route::get('products-statistics', [ProductController::class, 'statistics']);
    Route::get('products-categories', [ProductController::class, 'categories']);
    Route::get('products-search', [ProductController::class, 'search']);

    // Product Categories API
    Route::apiResource('product-categories', App\Http\Controllers\Api\ProductCategoryController::class)->names('api.product-categories');
    Route::post('product-categories/{productCategory}/toggle-status', [App\Http\Controllers\Api\ProductCategoryController::class, 'toggleStatus']);
    Route::post('product-categories/bulk-action', [App\Http\Controllers\Api\ProductCategoryController::class, 'bulkAction']);
    Route::get('product-categories-statistics', [App\Http\Controllers\Api\ProductCategoryController::class, 'statistics']);
    Route::get('product-categories-active', [App\Http\Controllers\Api\ProductCategoryController::class, 'active']);
    Route::get('product-categories-tree', [App\Http\Controllers\Api\ProductCategoryController::class, 'tree']);
    
    Route::apiResource('quotes', QuoteController::class)->names('api.quotes');
    Route::post('quotes/{quote}/change-status', [QuoteController::class, 'changeStatus']);
    Route::get('quotes/{quote}/convert-to-invoice', [QuoteController::class, 'convertToInvoice']);
    
    Route::apiResource('invoices', InvoiceController::class)->names('api.invoices');
    Route::post('invoices/{invoice}/change-status', [InvoiceController::class, 'changeStatus']);
    Route::post('invoices/{invoice}/mark-as-paid', [InvoiceController::class, 'markAsPaid']);
    Route::get('invoices-statistics', [InvoiceController::class, 'statistics']);
    
    Route::apiResource('orders', OrderController::class)->names('api.orders');
    Route::post('orders/{order}/change-status', [OrderController::class, 'changeStatus']);
    Route::post('orders/{order}/mark-as-completed', [OrderController::class, 'markAsCompleted']);
    Route::get('orders-statistics', [OrderController::class, 'statistics']);
    
    Route::apiResource('deliveries', DeliveryController::class)->names('api.deliveries');
    Route::post('deliveries/{delivery}/change-status', [DeliveryController::class, 'changeStatus']);
    Route::post('deliveries/{delivery}/mark-as-delivered', [DeliveryController::class, 'markAsDelivered']);
    Route::get('deliveries-statistics', [DeliveryController::class, 'statistics']);
    
    Route::apiResource('employees', EmployeeController::class)->names('api.employees');
    Route::post('employees/{employee}/change-status', [EmployeeController::class, 'changeStatus']);
    Route::get('employees/{employee}/salaries', [EmployeeController::class, 'salaries']);
    Route::post('employees/{employee}/add-salary', [EmployeeController::class, 'addSalary']);
    Route::get('employees-statistics', [EmployeeController::class, 'statistics']);
    
    Route::apiResource('payments', PaymentController::class)->names('api.payments');
    Route::get('payments-statistics', [PaymentController::class, 'statistics']);
    Route::get('clients/{client}/payments', [PaymentController::class, 'byClient']);
    Route::get('invoices/{invoice}/payments', [PaymentController::class, 'byInvoice']);

    // Suppliers API
    Route::apiResource('suppliers', App\Http\Controllers\Api\SupplierController::class)->names('api.suppliers');
    Route::post('suppliers/{supplier}/toggle-status', [App\Http\Controllers\Api\SupplierController::class, 'toggleStatus']);
    Route::post('suppliers/bulk-action', [App\Http\Controllers\Api\SupplierController::class, 'bulkAction']);
    Route::get('suppliers-statistics', [App\Http\Controllers\Api\SupplierController::class, 'statistics']);
    Route::get('suppliers-active', [App\Http\Controllers\Api\SupplierController::class, 'active']);

    // Projects API
    Route::apiResource('projects', App\Http\Controllers\Api\ProjectController::class)->names('api.projects');
    Route::post('projects/{project}/change-status', [App\Http\Controllers\Api\ProjectController::class, 'changeStatus']);
    Route::post('projects/{project}/add-team-member', [App\Http\Controllers\Api\ProjectController::class, 'addTeamMember']);
    Route::delete('projects/{project}/remove-team-member/{teamMemberId}', [App\Http\Controllers\Api\ProjectController::class, 'removeTeamMember']);
    Route::get('projects-statistics', [App\Http\Controllers\Api\ProjectController::class, 'statistics']);
    Route::get('projects-active', [App\Http\Controllers\Api\ProjectController::class, 'active']);

    // Project Tasks API
    Route::apiResource('projects.tasks', App\Http\Controllers\Api\ProjectTaskController::class)->names('api.project-tasks');
    Route::post('projects/{project}/tasks/{task}/change-status', [App\Http\Controllers\Api\ProjectTaskController::class, 'changeStatus']);
    Route::post('projects/{project}/tasks/{task}/add-comment', [App\Http\Controllers\Api\ProjectTaskController::class, 'addComment']);
    Route::post('projects/{project}/tasks/bulk-action', [App\Http\Controllers\Api\ProjectTaskController::class, 'bulkAction']);
    Route::get('projects/{project}/tasks-statistics', [App\Http\Controllers\Api\ProjectTaskController::class, 'statistics']);
    Route::get('projects/{project}/tasks-active', [App\Http\Controllers\Api\ProjectTaskController::class, 'active']);

    // Statistics API
    Route::prefix('statistics')->name('statistics.')->group(function () {
        Route::get('dashboard', [App\Http\Controllers\Api\StatisticsController::class, 'dashboard']);
        Route::get('sales', [App\Http\Controllers\Api\StatisticsController::class, 'sales']);
        Route::get('financial', [App\Http\Controllers\Api\StatisticsController::class, 'financial']);
        Route::get('inventory', [App\Http\Controllers\Api\StatisticsController::class, 'inventory']);
        Route::get('clients', [App\Http\Controllers\Api\StatisticsController::class, 'clients']);
        Route::get('employees', [App\Http\Controllers\Api\StatisticsController::class, 'employees']);
        Route::get('projects', [App\Http\Controllers\Api\StatisticsController::class, 'projects']);
        Route::get('performance', [App\Http\Controllers\Api\StatisticsController::class, 'performance']);
    });

    // Global search
    Route::get('search', [App\Http\Controllers\SearchController::class, 'search']);

    // Dashboard data
    Route::get('dashboard', function () {
        return response()->json([
            'success' => true,
            'data' => [
                'stats' => [
                    'total_clients' => \App\Models\Client::count(),
                    'total_products' => \App\Models\Product::count(),
                    'total_quotes' => \App\Models\Quote::count(),
                    'total_invoices' => \App\Models\Invoice::count(),
                    'total_orders' => \App\Models\Order::count(),
                    'total_deliveries' => \App\Models\Delivery::count(),
                    'total_employees' => \App\Models\Employee::count(),
                ],
                'financial_stats' => [
                    'total_revenue' => \App\Models\Invoice::where('status', 'paid')->sum('total'),
                    'pending_payments' => \App\Models\Invoice::where('status', 'sent')->sum('total'),
                    'overdue_invoices' => \App\Models\Invoice::overdue()->sum('total'),
                ],
                'low_stock_products' => \App\Models\Product::lowStock()->get(),
                'recent_quotes' => \App\Models\Quote::with('client')->latest()->take(5)->get(),
                'recent_invoices' => \App\Models\Invoice::with('client')->latest()->take(5)->get(),
                'pending_orders' => \App\Models\Order::with('client')->where('status', 'pending')->get(),
            ]
        ]);
    });
});
