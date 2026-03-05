<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\ShippingWebhookController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', \App\Livewire\DashboardIndex::class)->middleware(['auth', 'verified'])->name('dashboard');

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
    Route::get('/admin', \App\Livewire\AdminDashboard::class)->name('admin.dashboard');
    Route::get('/admin/vendors', \App\Livewire\VendorApproval::class)->name('admin.vendors');
    Route::get('/products', \App\Livewire\ProductIndex::class)->name('products.index');
    Route::get('/products/create', \App\Livewire\ProductCreate::class)->name('products.create');
    Route::get('/customers', \App\Livewire\CustomerIndex::class)->name('customers.index');
    Route::get('/customers/create', \App\Livewire\CustomerIndex::class)->name('customers.create');
    Route::get('/customers/{customer}', \App\Livewire\CustomerProfile::class)->name('customers.show');
    Route::get('/customers/{customer}/edit', \App\Livewire\CustomerProfile::class)->name('customers.edit');
    Route::get('/sales', \App\Livewire\SalesDashboard::class)->name('sales.dashboard');
    Route::get('/settings', \App\Livewire\SystemSettings::class)->name('admin.settings');
    Route::get('/vendor/approval', \App\Livewire\VendorApproval::class)->name('vendor.approval');
});

// ─── POS & Cashier Routes (Admin & Cashier) ────────────────────────
Route::middleware(['auth', 'check.role:admin,cashier'])->group(function () {
    Route::get('/pos', \App\Livewire\PosTerminal::class)->name('pos.terminal');
    Route::get('/orders', \App\Livewire\OrderIndex::class)->name('orders.index');
    Route::get('/orders/{order}', \App\Livewire\OrderDetail::class)->name('orders.show');
});

require __DIR__.'/auth.php';
