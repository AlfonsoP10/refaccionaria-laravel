<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\CotizacionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ShopController;


/*
|----------------------------------------
| AUTH
|----------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|----------------------------------------
| TIENDA (USUARIO)
|----------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    Route::get('/tienda', [ShopController::class, 'index'])->name('tienda');


});

/*
|----------------------------------------
| DASHBOARD (ADMIN)
|----------------------------------------
*/
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'admin'])
    ->name('dashboard');

/*
|----------------------------------------
| PRODUCTOS (ADMIN)
|----------------------------------------
*/
Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('productos', ProductoController::class);
});

/*
|----------------------------------------
| VENTAS (ADMIN)
|----------------------------------------
*/
Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/ventas', [VentaController::class, 'index'])->name('ventas.index');
    Route::get('/ventas/create', [VentaController::class, 'create'])->name('ventas.create');
    Route::post('/ventas', [VentaController::class, 'store'])->name('ventas.store');
    Route::get('/ventas/{id}', [VentaController::class, 'show'])->name('ventas.show');
    Route::get('/ventas/pdf/{id}', [VentaController::class, 'pdf'])->name('ventas.pdf');

});

/*
|----------------------------------------
| CLIENTES (ADMIN)
|----------------------------------------
*/
Route::resource('clientes', ClienteController::class)
    ->middleware(['auth', 'admin']);

/*
|----------------------------------------
| COTIZACIONES (ADMIN)
|----------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    Route::resource('cotizaciones', CotizacionController::class);


    Route::get('/cotizaciones/pdf/{id}', [CotizacionController::class, 'pdf'])->name('cotizaciones.pdf');
    Route::get('/cotizaciones/convertir/{id}', [CotizacionController::class, 'convertirAVenta'])->name('cotizaciones.convertir');

});
