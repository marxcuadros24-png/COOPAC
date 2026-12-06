<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ComunicadoController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/solicitar-analista', [HomeController::class, 'storeAnalystRequest'])
    ->middleware('throttle:10,1')
    ->name('analyst.store');

// Conócenos y Órganos de Gobierno
Route::get('/nuestra-historia', [PageController::class, 'institutional'])->defaults('slug', 'historia')->name('historia');
Route::get('/quienes-somos', [PageController::class, 'institutional'])->defaults('slug', 'quienes')->name('quienes');
Route::get('/estatuto', [PageController::class, 'institutional'])->defaults('slug', 'estatuto')->name('estatuto');
Route::get('/asamblea-de-delegados', [PageController::class, 'institutional'])->defaults('slug', 'asamblea')->name('asamblea');
Route::get('/consejo-de-administracion', [PageController::class, 'institutional'])->defaults('slug', 'administracion')->name('administracion');
Route::get('/consejo-de-vigilancia', [PageController::class, 'institutional'])->defaults('slug', 'vigilancia')->name('vigilancia');
Route::get('/comite-de-educacion', [PageController::class, 'institutional'])->defaults('slug', 'educacion')->name('educacion');
Route::get('/comite-electoral', [PageController::class, 'institutional'])->defaults('slug', 'electoral')->name('electoral');
Route::get('/gerencia', [PageController::class, 'institutional'])->defaults('slug', 'gerencia')->name('gerencia');

// Productos, Agencias y Noticias
Route::get('/aportes', [PageController::class, 'aportes'])->name('aportes');
Route::get('/hazte-socio', [PageController::class, 'hazteSocio'])->name('hazte-socio');
Route::get('/creditos', [PageController::class, 'creditos'])->name('creditos');
Route::get('/ahorros', [PageController::class, 'ahorros'])->name('ahorros');
Route::get('/agencias', [PageController::class, 'agencias'])->name('agencias');
Route::get('/noticias', [PageController::class, 'noticias'])->name('noticias');
Route::get('/convocatorias', [PageController::class, 'convocatorias'])->name('convocatorias');
Route::get('/libro-de-reclamaciones', [ComplaintController::class, 'create'])->name('libro-reclamaciones');
Route::post('/libro-de-reclamaciones', [ComplaintController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('libro-reclamaciones.store');

// Administrador de Comunicados
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('auth')->group(function () {
        Route::get('/', fn () => redirect()->route('admin.comunicados.index'));
        Route::get('/comunicados', [ComunicadoController::class, 'index'])->name('comunicados.index');
        Route::post('/comunicados', [ComunicadoController::class, 'store'])->name('comunicados.store');
        Route::patch('/comunicados/{comunicado}', [ComunicadoController::class, 'update'])->name('comunicados.update');
        Route::post('/comunicados/{comunicado}/move', [ComunicadoController::class, 'move'])->name('comunicados.move');
        Route::delete('/comunicados/{comunicado}', [ComunicadoController::class, 'destroy'])->name('comunicados.destroy');

        Route::post('/convocatorias', [ComunicadoController::class, 'storeConvocatoria'])->name('convocatorias.store');
        Route::patch('/convocatorias/{convocatoria}', [ComunicadoController::class, 'toggleConvocatoria'])->name('convocatorias.toggle');
        Route::delete('/convocatorias/{convocatoria}', [ComunicadoController::class, 'destroyConvocatoria'])->name('convocatorias.destroy');
    });
});
