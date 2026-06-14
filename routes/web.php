<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\InventoryController;

// ── Public ───────────────────────────────────────────────────
Route::get('/',        [AuthController::class, 'showLogin'])->name('login');
Route::get('/login',   [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',  [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ── Authenticated ─────────────────────────────────────────────
Route::middleware('auth.session')->group(function () {

    Route::get('/dashboard', [AuthController::class, 'dashboard'])
         ->middleware('permission:reports.view')
         ->name('dashboard');

    // Employees CRUD — permission gated
    Route::get   ('employees',           [EmployeeController::class, 'index'])  ->middleware('permission:employees.view')  ->name('employees.index');
    Route::get   ('employees/create',    [EmployeeController::class, 'create']) ->middleware('permission:employees.create')->name('employees.create');
    Route::post  ('employees',           [EmployeeController::class, 'store'])  ->middleware('permission:employees.create')->name('employees.store');
    Route::get   ('employees/{id}/edit', [EmployeeController::class, 'edit'])   ->middleware('permission:employees.edit')  ->name('employees.edit');
    Route::put   ('employees/{id}',      [EmployeeController::class, 'update']) ->middleware('permission:employees.edit')  ->name('employees.update');
    Route::delete('employees/{id}',      [EmployeeController::class, 'destroy'])->middleware('permission:employees.delete')->name('employees.destroy');

    // Customers CRUD — permission gated
    Route::get   ('customers',           [CustomerController::class, 'index'])  ->middleware('permission:customers.view')  ->name('customers.index');
    Route::get   ('customers/create',    [CustomerController::class, 'create']) ->middleware('permission:customers.create')->name('customers.create');
    Route::post  ('customers',           [CustomerController::class, 'store'])  ->middleware('permission:customers.create')->name('customers.store');
    Route::get   ('customers/{id}/edit', [CustomerController::class, 'edit'])   ->middleware('permission:customers.edit')  ->name('customers.edit');
    Route::put   ('customers/{id}',      [CustomerController::class, 'update']) ->middleware('permission:customers.edit')  ->name('customers.update');
    Route::delete('customers/{id}',      [CustomerController::class, 'destroy'])->middleware('permission:customers.delete')->name('customers.destroy');


    // Order Management Routes
    Route::get('/orders',               [OrderController::class, 'index'])      ->middleware('permission:orders.view')      ->name('orders.index');
    Route::get('/orders/create',        [OrderController::class, 'create'])     ->middleware('permission:orders.create')    ->name('orders.create');
    Route::post('/orders',              [OrderController::class, 'store'])      ->middleware('permission:orders.create')    ->name('orders.store');

    //Inventory
    Route::get('/inventory',            [InventoryController::class, 'index'])  ->middleware('permission:inventory.view')   ->name('inventory.index');
    Route::get('/inventory/create',     [InventoryController::class, 'create']) ->middleware('permission:inventory.create') ->name('inventory.create');
    Route::post('/inventory',           [InventoryController::class, 'store'])  ->middleware('permission:inventory.create') ->name('inventory.store');
    Route::get('/inventory/{id}/edit',  [InventoryController::class, 'edit'])   ->middleware('permission:inventory.edit')   ->name('inventory.edit');
    Route::put('/inventory/{id}',       [InventoryController::class, 'update']) ->middleware('permission:inventory.edit')   ->name('inventory.update');
    Route::post('/inventory/{id}/restock', [InventoryController::class, 'restock'])->middleware('permission:inventory.edit')->name('inventory.restock');
    Route::delete('/inventory/{id}',    [InventoryController::class, 'destroy'])->middleware('permission:inventory.delete') ->name('inventory.destroy');

    // ── Super Admin only ──────────────────────────────────────
    Route::prefix('admin')->name('admin.')->middleware('super.admin')->group(function () {

        // Role tagging
        Route::get ('roles',        [RoleController::class,       'index'])  ->name('roles.index');
        Route::post('roles/assign', [RoleController::class,       'assign']) ->name('roles.assign');

        // Per-employee permissions
        Route::get ('permissions',           [PermissionController::class, 'index'])  ->name('permissions.index');
        Route::get ('permissions/{id}/edit', [PermissionController::class, 'edit'])   ->name('permissions.edit');
        Route::put ('permissions/{id}',      [PermissionController::class, 'update']) ->name('permissions.update');

        // Audit logs
        Route::get('audit',      [AuditLogController::class, 'index'])->name('audit.index');
        Route::get('audit/{id}', [AuditLogController::class, 'show']) ->name('audit.show');
    });
});