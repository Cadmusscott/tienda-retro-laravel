<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecuperacionCuentaController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminProductoController;
use App\Http\Controllers\AdminMensajeController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\AdminTicketController;
use App\Http\Controllers\TiendaController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\ClienteChatController;

// ==========================================
// RUTAS PÚBLICAS (Clientes)
// ==========================================

// Tienda
Route::get('/', [TiendaController::class, 'index'])->name('tienda.index');
Route::post('/tienda/comprar', [TiendaController::class, 'comprar'])->name('tienda.comprar');

// Soporte Público (Crear tickets)
Route::get('/soporte', [TicketController::class, 'create'])->name('tickets.create');
Route::post('/soporte', [TicketController::class, 'store'])->name('tickets.store');

// Recuperar Cuenta
Route::get('/recuperar-cuenta', [RecuperacionCuentaController::class, 'create'])->name('recuperar-cuenta');
Route::post('/recuperar-cuenta', [RecuperacionCuentaController::class, 'store'])->name('recuperar-cuenta.store');

// API para Tasa BCV
Route::get('/api/tasa-bcv', [AdminProductoController::class, 'tasaBcv'])->name('api.tasa');

// Chat de Clientes
Route::get('/chat/contactos', [ClienteChatController::class, 'contactos'])->name('chat.contactos');
Route::get('/chat/fetch/{receptor_id}', [ClienteChatController::class, 'fetch'])->name('chat.fetch');
Route::post('/chat/enviar', [ClienteChatController::class, 'store'])->name('chat.enviar');


// ==========================================
// RUTAS DE ADMINISTRACIÓN (Protegidas)
// ==========================================

// 1. Login de Administradores (Ruta Secreta)
Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login.post');
});

// 2. Panel de Administración (Requiere ser Admin)
Route::middleware('auth:admin')->prefix('admin')->group(function () {

    Route::get('/dashboard', function () {
        return redirect()->route('admin.resumen');
    })->name('dashboard');

    Route::get('/resumen', [AdminController::class, 'resumen'])->name('admin.resumen');
    Route::get('/productos', [AdminProductoController::class, 'index'])->name('admin.productos');
    Route::post('/productos', [AdminProductoController::class, 'store'])->name('admin.productos.store');
    Route::put('/productos/{producto}', [AdminProductoController::class, 'update'])->name('admin.productos.update');
    Route::get('/mensajes', [AdminMensajeController::class, 'index'])->name('admin.mensajes');
    Route::get('/mensajes/fetch/{receptor_id}', [AdminMensajeController::class, 'fetch'])->name('admin.mensajes.fetch');
    Route::post('/mensajes', [AdminMensajeController::class, 'store'])->name('admin.mensajes.store');
    Route::get('/tickets', [AdminTicketController::class, 'index'])->name('admin.tickets');
    Route::put('/tickets/{ticket}', [AdminTicketController::class, 'update'])->name('admin.tickets.update');

    // Ruta de logout para admin
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
});


// ==========================================
// RUTAS DE USUARIO GENERAL
// ==========================================

Route::middleware('auth')->group(function () {
    // Perfil (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
