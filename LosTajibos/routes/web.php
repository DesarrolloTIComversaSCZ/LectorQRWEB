<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomologationController;
use App\Http\Controllers\ProviderInvoiceController;
use App\Http\Controllers\SAP\SAPController;
use NunoMaduro\Collision\Provider;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect('login');
});
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
// PASSWORD RECOVERY
Route::post('/password/recovery', [AuthController::class, 'sendRecoveryPassword'])->name('password.recovery');
Route::get('/usuario/reset-password/{id}/{token}', [PasswordController::class, 'edit'])->name('password.edit');
Route::post('/usuario/reset-password', [PasswordController::class, 'update'])->name('password.update');

Route::middleware('auth')->group(function () {
    Route::get('/usuarios', [UserController::class, 'index'])->name('user.index')->middleware('hasPermissions:SuperAdmin,Admin');
    Route::get('/usuarios/crear', [UserController::class, 'create'])->name('user.create')->middleware('hasPermissions:SuperAdmin,Admin');
    Route::post('/usuarios/crear', [UserController::class, 'store'])->name('user.store')->middleware('hasPermissions:SuperAdmin,Admin');
    Route::post('/usuario/disable', [UserController::class, 'Disable'])->name('user.disable')->middleware('hasPermissions:SuperAdmin,Admin');
    Route::post('/usuario/enable', [UserController::class, 'Enable'])->name('user.enable')->middleware('hasPermissions:SuperAdmin,Admin');
    Route::post('/usuario/request-reset-password', [PasswordController::class, 'Request_Reset'])->name('password.request.reset')->middleware('hasPermissions:SuperAdmin,Admin');

    Route::get('/facturas/proveedor', [ProviderInvoiceController::class, 'index'])->name('provider.invoice.index');
    Route::get('/facturas/proveedor/sincronizadas', [ProviderInvoiceController::class, 'synchronized'])->name('provider.invoice.synchronized');
    Route::get('/facturas/proveedor/eliminadas', [ProviderInvoiceController::class, 'failed'])->name('provider.invoice.failed');
    Route::delete('/facturas/proveedor/eliminar', [ProviderInvoiceController::class, 'destroy'])->name('provider.invoice.delete');
    Route::post('/facturas/proveedor/reactivar', [ProviderInvoiceController::class, 'reactivate'])->name('provider.invoice.reactivate');
    Route::get('/facturas/proveedor/crear', [ProviderInvoiceController::class, 'create'])->name('provider.invoice.create');
    Route::post('/facturas/proveedor/crear', [ProviderInvoiceController::class, 'store'])->name('provider.invoice.store');
    Route::get('/facturas/proveedor/ver/{id}', [ProviderInvoiceController::class, 'show'])->name('provider.invoice.show');
    Route::post('/facturas/proveedor/siat/descargar', [ProviderInvoiceController::class, 'getInvoiceFromSiat'])->name('provider.invoice.siat.download');
    Route::post('/facturas/proveedor/sync/SAP', [ProviderInvoiceController::class, 'syncToSAP'])->name('provider.invoice.sync.SAP');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::group(['prefix' => '/homologaciones'], function () {
        Route::get('/', [HomologationController::class, 'index'])->name('homologation.index');
        Route::get('/create', [HomologationController::class, 'create'])->name('homologation.create');
        Route::post('/store', [HomologationController::class, 'store'])->name('homologation.store');
        Route::get('/edit/{id}', [HomologationController::class, 'edit'])->name('homologation.edit');
        Route::put('/update', [HomologationController::class, 'update'])->name('homologation.update');
        Route::delete('/delete', [HomologationController::class, 'delete'])->name('homologation.delete');
    });
});
Route::get('/prueba', [ProviderInvoiceController::class, 'test']);


require __DIR__ . '/auth.php';