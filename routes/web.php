<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Public\LandingController;
use App\Http\Controllers\Public\MenuController;

use App\Http\Controllers\Merchant\ProfileController as MerchantProfileController;
use App\Http\Controllers\Merchant\MenuController as MerchantMenuController;
use App\Http\Controllers\Merchant\OrderController as MerchantOrderController;
use App\Http\Controllers\Merchant\InvoiceController as MerchantInvoiceController;
use App\Http\Controllers\Merchant\DashboardController as MerchantDashboardController;
use App\Http\Controllers\Merchant\PaymentVerificationController;

use App\Http\Controllers\Customer\MerchantBrowseController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\OrderController as CustomerOrderController;
use App\Http\Controllers\Customer\InvoiceController as CustomerInvoiceController;
use App\Http\Controllers\Customer\PaymentController as CustomerPaymentController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;

use App\Http\Controllers\Admin\MerchantApprovalController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\MonitorController;
use App\Http\Controllers\Admin\SettingsController;

Route::get('/', [LandingController::class, 'index'])->name('public.landing');
Route::get('/menu/{menuItem}', [MenuController::class, 'show'])->name('public.menu.show');

Route::middleware(['auth', 'role:merchant'])
    ->prefix('merchant')
    ->name('merchant.')
    ->group(function () {
        Route::get('/dashboard', [MerchantDashboardController::class, 'index'])->name('dashboard');

        Route::get('/profile', [MerchantProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [MerchantProfileController::class, 'update'])->name('profile.update');

        Route::resource('/menu', MerchantMenuController::class)->except(['show']);

        Route::get('/orders', [MerchantOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [MerchantOrderController::class, 'show'])->name('orders.show');
        Route::post('/orders/{order}/status', [MerchantOrderController::class, 'updateStatus'])->name('orders.status');

        Route::get('/invoices', [MerchantInvoiceController::class, 'index'])->name('invoices.index');
        Route::get('/invoices/{invoice}', [MerchantInvoiceController::class, 'show'])->name('invoices.show');
        Route::get('/invoices/{invoice}/download', [MerchantInvoiceController::class, 'download'])->name('invoices.download');
        Route::get('/payments', [PaymentVerificationController::class, 'index'])->name('payments.index');
        Route::post('/payments/{payment}/approve', [PaymentVerificationController::class, 'approve'])->name('payments.approve');
        Route::post('/payments/{payment}/reject', [PaymentVerificationController::class, 'reject'])->name('payments.reject');
    });

Route::middleware(['auth', 'role:customer'])
    ->prefix('customer')
    ->name('customer.')
    ->group(function () {
        Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');

        Route::get('/merchants', [MerchantBrowseController::class, 'index'])->name('merchants.index');
        Route::get('/merchants/{merchant}', [MerchantBrowseController::class, 'show'])->name('merchants.show');

        Route::get('/checkout/{merchant}', [CheckoutController::class, 'create'])->name('checkout.create');
        Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

        Route::get('/orders', [CustomerOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [CustomerOrderController::class, 'show'])->name('orders.show');

        Route::get('/invoices', [CustomerInvoiceController::class, 'index'])->name('invoices.index');
        Route::get('/invoices/{invoice}', [CustomerInvoiceController::class, 'show'])->name('invoices.show');
        Route::get('/invoices/{invoice}/download', [CustomerInvoiceController::class, 'download'])->name('invoices.download');
        Route::post('/invoices/{invoice}/payments', [CustomerPaymentController::class, 'store'])->name('payments.store');
    });

Route::middleware(['auth','role:admin,super_admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [ReportController::class, 'dashboard'])->name('dashboard');

        Route::get('/merchants', [MerchantApprovalController::class, 'index'])->name('merchants.index');
        Route::post('/merchants/{merchant}/approve', [MerchantApprovalController::class, 'approve'])->name('merchants.approve');
        Route::post('/merchants/{merchant}/suspend', [MerchantApprovalController::class, 'suspend'])->name('merchants.suspend');
        Route::post('/merchants/{merchant}/unsuspend', [MerchantApprovalController::class, 'unsuspend'])->name('merchants.unsuspend');

        Route::resource('/banners', BannerController::class)->except(['show']);
        Route::patch('/banners/{banner}/toggle', [BannerController::class, 'toggleActive'])->name('banners.toggle');

        Route::get('/monitor', [MonitorController::class, 'index'])->name('monitor.index');

        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');

        Route::get('/settings/fee', [SettingsController::class, 'fee'])->name('settings.fee');
        Route::put('/settings/fee', [SettingsController::class, 'feeUpdate'])->name('settings.fee.update');
    });

require __DIR__ . '/auth.php';
