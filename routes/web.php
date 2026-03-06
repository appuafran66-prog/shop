<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\ShippingWebhookController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', \App\Http\Livewire\DashboardIndex::class)->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ─── Public Routes ──────────────────────────────────────────────────
Route::get('/track/{order_number}', [TrackingController::class, 'track'])->name('track.order');
Route::post('/webhook/shipping', [ShippingWebhookController::class, 'handle'])->name('webhook.shipping');

// ─── Admin Routes ───────────────────────────────────────────────────
Route::middleware(['auth', 'check.role:admin'])->group(function () {
    Route::get('/admin', \App\Http\Livewire\AdminDashboard::class)->name('admin.dashboard');
    Route::get('/admin/vendors', \App\Http\Livewire\VendorApproval::class)->name('admin.vendors');
    Route::get('/products', \App\Http\Livewire\ProductIndex::class)->name('products.index');
    Route::get('/products/create', \App\Http\Livewire\ProductCreate::class)->name('products.create');
    Route::get('/customers', \App\Http\Livewire\CustomerIndex::class)->name('customers.index');
    Route::get('/customers/create', \App\Http\Livewire\CustomerIndex::class)->name('customers.create');
    Route::get('/customers/{customer}', \App\Http\Livewire\CustomerProfile::class)->name('customers.show');
    Route::get('/customers/{customer}/edit', \App\Http\Livewire\CustomerProfile::class)->name('customers.edit');
    Route::get('/sales', \App\Http\Livewire\SalesDashboard::class)->name('sales.dashboard');
    Route::get('/settings', \App\Http\Livewire\SystemSettings::class)->name('admin.settings');
    Route::get('/vendor/approval', \App\Http\Livewire\VendorApproval::class)->name('vendor.approval');

    // Inventory Management
    Route::get('/inventory', \App\Http\Livewire\InventoryIndex::class)->name('inventory.index');

    // Reports & Analytics
    Route::get('/reports', \App\Http\Livewire\ReportsIndex::class)->name('reports.index');

    // Payments Management
    Route::get('/payments', \App\Http\Livewire\PaymentsIndex::class)->name('payments.index');

    // Users Management
    Route::get('/users', \App\Http\Livewire\UsersIndex::class)->name('users.index');
});

// ─── POS & Cashier Routes (Admin & Cashier) ────────────────────────
Route::middleware(['auth', 'check.role:admin,cashier'])->group(function () {
    Route::get('/pos', \App\Http\Livewire\PosTerminal::class)->name('pos.terminal');
    Route::get('/orders', \App\Http\Livewire\OrderIndex::class)->name('orders.index');
    Route::get('/orders/{order}', \App\Http\Livewire\OrderDetail::class)->name('orders.show');
});

require __DIR__.'/auth.php';
