<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\QuejaController;
use App\Http\Controllers\UserController;
use App\Models\HistorialEstado;
use Illuminate\Support\Facades\Route;

// Panel de administrador
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/historial', [QuejaController::class, 'adminHistorial'])->name('historial');
    Route::post('/quejas/{id}/reasignar', [QuejaController::class, 'reasignarInspector'])->name('reasignar');

    // Gestión de usuarios
    Route::get('/usuarios', [UserController::class, 'index'])->name('usuarios');
    Route::prefix('usuarios')->name('usuarios.')->group(function () {
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('/{id}', [UserController::class, 'update'])->name('update');
        Route::delete('/{id}', [UserController::class, 'destroy'])->name('destroy');
    });
});

// Rutas de radicación de quejas
Route::get('/radicar', [QuejaController::class, 'create'])->name('radicar.create');
Route::post('/radicar', [QuejaController::class, 'store'])->name('radicar.store');

// Ruta de seguimiento de quejas
Route::get('/seguimiento', [QuejaController::class, 'mostrarFormulario'])->name('seguimiento');
Route::get('/seguimiento/consultar', [QuejaController::class, 'consultar'])->name('seguimiento.consultar');

// RUTAS PÚBLICAS (CIUDADANO)
Route::get('/', function () {
    return redirect()->route('index');
});

Route::get('/index', function () {
    return view('index');
})->name('index');

// LOGIN / LOGOUT
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// RUTAS PROTEGIDAS (INSPECTOR)
Route::middleware(['auth'])->prefix('inspector')->name('inspector.')->group(function () {
    Route::get('/quejas', [QuejaController::class, 'inspectorQuejas'])->name('quejas');
    Route::post('/quejas/{id}/cambiar-estado', [QuejaController::class, 'cambiarEstado'])->name('quejas.cambiarEstado');
    Route::get('/quejas/{id}/detalles', [QuejaController::class, 'detallesQueja'])->name('quejas.detalles');

    Route::get('/multas/registrar', function () {
        return view('inspector.registrar-multa');
    })->name('registrar-multa');
    Route::post('/multas/registrar', [QuejaController::class, 'registrarMulta'])->name('multas.registrar.store');
    Route::get('/multas/quejas-disponibles', [QuejaController::class, 'quejasDisponiblesParaMulta'])->name('multas.quejasDisponibles');

    Route::get('/recibos', [QuejaController::class, 'misRecibos'])->name('recibos');
    Route::get('/recibos/{id}/ver', [QuejaController::class, 'verRecibo'])->name('recibos.ver');

    Route::get('/infracciones', [QuejaController::class, 'catalogoInfracciones'])->name('infracciones');
});

// Rutas de comunicación (comentarios/notas)
Route::middleware(['auth'])->prefix('quejas')->name('quejas.')->group(function () {
    Route::get('/{id}/conversacion', [QuejaController::class, 'obtenerConversacion'])->name('conversacion');
    Route::post('/{id}/notas', [QuejaController::class, 'enviarNota'])->name('enviarNota');
});

Route::get('/api/infracciones', function () {
    return App\Models\Infraccion::all();
});
