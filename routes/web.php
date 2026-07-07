<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

//Owner & cashier
Route::get('/products/show', function () {
    return Inertia::render('Products/Products');
})->middleware(['auth',  'role:owner,cashier'])->name('products.show');
Route::get('/customers', function () {
    return Inertia::render('Customers/Customers');
})->middleware(['auth',  'role:owner,cashier'])->name('manage.customers');

//Owner & Admin
Route::get('/dashboard/management', function () {
    return Inertia::render('Dashboard/Management');
})->middleware(['auth',  'role:admin,owner'])->name('dashboard.management');
//Owner
Route::get('/stock/adjustments', function () {
    return Inertia::render('Inventory/Stock_ajustment');
})->middleware(['auth',  'role:owner'])->name('stock.adjustments.index');
Route::get('/categories', function () {
    return Inertia::render('Categories/Categories');
})->middleware(['auth',  'role:owner'])->name('categories.index');
Route::get('/Ai/summaries', function () {
    return Inertia::render('Ai/Ai_summaries');
})->middleware(['auth',  'role:owner'])->name('ai.summaries');
Route::get('/Ai/requests', function () {
    return Inertia::render('Ai/Ai_requests');
})->middleware(['auth',  'role:owner'])->name('ai.requests');
Route::get('/stock/Purchases', function () {
    return Inertia::render('Purchases/Purchases');
})->middleware(['auth',  'role:owner'])->name('purchases');
Route::get('/expenses', function () {
    return Inertia::render('Expenses/Expenses');
})->middleware(['auth',  'role:owner'])->name('expenses');
Route::get('/expenses/receipts', function () {
    return Inertia::render('Expenses/Expense_receipts');
})->middleware(['auth',  'role:owner'])->name('expenses.receipts');
Route::get('/customers/tiers', function () {
    return Inertia::render('Customers/Customer_tiers');
})->middleware(['auth',  'role:owner'])->name('manage.customers.tiers');
Route::get('/customers/credit', function () {
    return Inertia::render('Customers/Credit');
})->middleware(['auth',  'role:owner'])->name('manage.customers.credit');
Route::get('/customers/credit', function () {
    return Inertia::render('Customers/Credit');
})->middleware(['auth',  'role:owner'])->name('manage.customers.credit');

Route::get('/supplier', function () {
    return Inertia::render('Suppliers/Suppliers');
})->middleware(['auth',  'role:owner'])->name('manage.supplier');
Route::get('/reports/sales/items', function () {
    return Inertia::render('Reports/Sale_items');
})->middleware(['auth',  'role:owner'])->name('reports.sales.items');
Route::get('/reports/sales', function () {
    return Inertia::render('Reports/Sale');
})->middleware(['auth',  'role:owner'])->name('reports.sales');
Route::get('/notifications/lowstock', function () {
    return Inertia::render('Notifications/Low_stock_threshold');
})->middleware(['auth',  'role:owner'])->name('lowstock');

//Admin
Route::get('/admin/management', function () {
    return Inertia::render('Administration/Employees');
})->middleware(['auth',  'role:admin'])->name('employees');
Route::get('/admin/setting', function () {
    return Inertia::render('Settings/Global_Settings');
})->middleware(['auth',  'role:admin'])->name('setting');
Route::get('/admin/store', function () {
    return Inertia::render('Settings/Stores');
})->middleware(['auth',  'role:admin'])->name('store');
Route::get('/admin/logs', function () {
    return Inertia::render('Reports/Activity_logs');
})->middleware(['auth',  'role:admin'])->name('logs');
Route::get('/admin/audit', function () {
    return Inertia::render('Reports/Audit_logs');
})->middleware(['auth',  'role:admin'])->name('audit');

//cashier
Route::get('/cashier/sale', function () {
    return Inertia::render('Sales/Sale');
})->middleware(['auth',  'role:cashier'])->name('sale');
Route::get('/cashier/sale_items', function () {
    return Inertia::render('Sales/Sale_items');
})->middleware(['auth',  'role:cashier'])->name('sale_items');
Route::get('/cashier/payments', function () {
    return Inertia::render('Sales/Payments');
})->middleware(['auth',  'role:cashier'])->name('payments');
Route::get('/cashier/customers', function () {
    return Inertia::render('Sales/Customers');
})->middleware(['auth',  'role:cashier'])->name('customers');
Route::get('/cashier/customers', function () {
    return Inertia::render('Sales/Customers');
})->middleware(['auth',  'role:cashier'])->name('customers');

//default dashboard roles
Route::get('/dashboard', function (Request $request) {
    $user = $request->user();
    if ($user->hasRole('admin')) {
        return Inertia::render('Dashboard/Admin');
    }
    if ($user->hasRole('cashier')) {
        return Inertia::render('Dashboard/Cashier');
    }
    if ($user->hasRole('owner')) {
        return Inertia::render('Dashboard/Owner');
    }
    abort(403, 'คุณไม่มีสิทธิ์เข้าถึงหน้านี้');
})->middleware(['auth'])->name('dashboard');

//manage profile user
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
