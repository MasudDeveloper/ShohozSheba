<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ServiceOrderController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\AutoMakerController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Authentication
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/logout', [AuthController::class, 'logout']);
if (app()->environment('local', 'testing')) {
    Route::get('/login-as/{role}', [AuthController::class, 'loginAs'])->name('login.as');
}

// Authenticated Shopkeeper Routes
Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Manual Services Orders
    Route::get('/custom-order', [ServiceOrderController::class, 'customOrderForm'])->name('orders.custom');
    Route::post('/custom-order', [ServiceOrderController::class, 'storeCustomOrder'])->name('orders.custom.store');
    Route::get('/service/{service:slug}', [ServiceOrderController::class, 'show'])->name('service.show');
    Route::post('/service/{service:slug}', [ServiceOrderController::class, 'store'])->name('service.order');
    Route::get('/work-history', [ServiceOrderController::class, 'history'])->name('orders.history');
    Route::post('/orders/{order}/message', [ServiceOrderController::class, 'sendMessage'])->name('orders.message');

    // Wallet & Recharge
    Route::get('/wallet', [WalletController::class, 'index'])->name('wallet.index');
    Route::post('/wallet/recharge', [WalletController::class, 'recharge'])->name('wallet.recharge');
    Route::get('/wallet/ledger', [WalletController::class, 'ledger'])->name('wallet.ledger');

    // Auto Document & Certificate Makers
    Route::prefix('maker')->name('maker.')->group(function () {
        Route::get('/nid', [AutoMakerController::class, 'nid'])->name('nid');
        Route::get('/smart-card', [AutoMakerController::class, 'smartCard'])->name('smart_card');
        Route::get('/birth-v1', [AutoMakerController::class, 'birthV1'])->name('birth_v1');
        Route::get('/birth-v2', [AutoMakerController::class, 'birthV2'])->name('birth_v2');
        Route::get('/marksheet', [AutoMakerController::class, 'marksheet'])->name('marksheet');
        Route::get('/certificate', [AutoMakerController::class, 'marksheet'])->name('certificate');
        Route::get('/tin', [AutoMakerController::class, 'tin'])->name('tin');
        Route::get('/trade', [AutoMakerController::class, 'trade'])->name('trade');
        Route::get('/vaccine', [AutoMakerController::class, 'vaccine'])->name('vaccine');
        Route::get('/disability', [AutoMakerController::class, 'nid'])->name('disability');
        Route::get('/signature', [AutoMakerController::class, 'signature'])->name('signature');
        Route::get('/bl-verify', [AutoMakerController::class, 'blVerify'])->name('bl_verify');
        Route::post('/save-debit', [AutoMakerController::class, 'saveAndDebit'])->name('save_debit');

        // Authentic Print & Download Views
        Route::get('/birth-v1/print/{record}', [AutoMakerController::class, 'printBirthV1'])->name('birth_v1.print');
        Route::get('/birth-v2/print/{record}', [AutoMakerController::class, 'printBirthV2'])->name('birth_v2.print');
        Route::get('/nid/print/{record}', [AutoMakerController::class, 'printNid'])->name('nid.print');
        Route::get('/smart-card/print/{record}', [AutoMakerController::class, 'printSmartCard'])->name('smart_card.print');
        Route::get('/trade/print/{record}', [AutoMakerController::class, 'printTrade'])->name('trade.print');
        Route::get('/marksheet/print/{record}', [AutoMakerController::class, 'printMarksheet'])->name('marksheet.print');
        Route::get('/tin/print/{record}', [AutoMakerController::class, 'printTin'])->name('tin.print');
        Route::get('/vaccine/print/{record}', [AutoMakerController::class, 'printVaccine'])->name('vaccine.print');
    });

    // Super Admin Routes
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/shopkeepers', [AdminController::class, 'shopkeepers'])->name('shopkeepers.index');
        Route::post('/shopkeepers', [AdminController::class, 'storeShopkeeper'])->name('shopkeepers.store');
        Route::post('/shopkeepers/{user}/balance', [AdminController::class, 'updateShopkeeperBalance'])->name('shopkeepers.balance');
        Route::post('/shopkeepers/{user}/toggle-status', [AdminController::class, 'toggleShopkeeperStatus'])->name('shopkeepers.toggle_status');

        Route::get('/recharges', [AdminController::class, 'recharges'])->name('recharges.index');
        Route::post('/recharges/{recharge}/approve', [AdminController::class, 'approveRecharge'])->name('recharges.approve');
        Route::post('/recharges/{recharge}/reject', [AdminController::class, 'rejectRecharge'])->name('recharges.reject');

        Route::get('/orders', [AdminController::class, 'orders'])->name('orders.index');
        Route::post('/orders', [AdminController::class, 'storeOrder'])->name('orders.store');
        Route::post('/orders/{order}/status', [AdminController::class, 'updateOrderStatus'])->name('orders.update_status');
        Route::post('/orders/{order}/message', [AdminController::class, 'sendOrderMessage'])->name('orders.message');
        Route::post('/orders/{order}/read-messages', [AdminController::class, 'markOrderMessagesRead'])->name('orders.read_messages');
        Route::delete('/orders/{order}', [AdminController::class, 'destroyOrder'])->name('orders.destroy');

        Route::get('/clones', [AdminController::class, 'clones'])->name('clones.index');
        Route::delete('/clones/records/{record}', [AdminController::class, 'destroyCloneRecord'])->name('clones.records.destroy');

        Route::get('/services', [AdminController::class, 'services'])->name('services.index');
        Route::post('/services', [AdminController::class, 'storeService'])->name('services.store');
        Route::post('/services/{service}/update', [AdminController::class, 'updateService'])->name('services.update');
        Route::post('/services/{service}/toggle-status', [AdminController::class, 'toggleServiceStatus'])->name('services.toggle_status');
        Route::post('/services/{service}/rate', [AdminController::class, 'updateServicePrice'])->name('services.update_rate');
        Route::delete('/services/{service}', [AdminController::class, 'destroyService'])->name('services.destroy');

        Route::get('/settings', [AdminController::class, 'settings'])->name('settings.index');
        Route::post('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');

        Route::get('/realtime-feed', [AdminController::class, 'realtimeFeed'])->name('realtime_feed');
        Route::post('/notice/update', [AdminController::class, 'updateSystemNotice'])->name('notice.update');
    });
});
