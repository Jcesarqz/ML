<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SimulatorController;
use App\Http\Controllers\AgenciesController;
use App\Http\Controllers\AporteController;
use App\Http\Controllers\CapitalController;
use App\Http\Controllers\AgencyController;
use App\Http\Controllers\ConfigController;
use App\Http\Controllers\CollaboratorsController;
use App\Http\Controllers\CollaboratorController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\RequestController;

Route::get('/', function () {
    return redirect()->route('simulator.index');
});

// Simulador de Créditos
Route::get('/simulador', [SimulatorController::class, 'index'])->name('simulator.index');

// Agencias
Route::prefix('agencias')->name('agencies.')->group(function () {
    Route::get('/', [AgenciesController::class, 'index'])->name('index');
    Route::get('/aporte', [AgenciesController::class, 'aporte'])->name('aporte');
    Route::get('/capital', [AgenciesController::class, 'capital'])->name('capital');

    // API Aportes
    Route::get('/aporte/data', [AporteController::class, 'list'])->name('aporte.data');
    Route::post('/aporte', [AporteController::class, 'store'])->name('aporte.store');
    Route::put('/aporte/{aporte}', [AporteController::class, 'update'])->name('aporte.update');
    Route::delete('/aporte/{aporte}', [AporteController::class, 'destroy'])->name('aporte.destroy');

    // API Capital
    Route::get('/capital/data', [CapitalController::class, 'list'])->name('capital.data');
    Route::get('/capital/available', [CapitalController::class, 'available'])->name('capital.available');
    Route::post('/capital', [CapitalController::class, 'store'])->name('capital.store');
    Route::put('/capital/{capital}', [CapitalController::class, 'update'])->name('capital.update');
    Route::delete('/capital/{capital}', [CapitalController::class, 'destroy'])->name('capital.destroy');

    // API Agencies
    Route::get('/agencias/data', [AgencyController::class, 'list'])->name('agency.data');
    Route::get('/agencias/options', [AgencyController::class, 'options'])->name('agency.options');
    Route::post('/agencias', [AgencyController::class, 'store'])->name('agency.store');
    Route::put('/agencias/{agency}', [AgencyController::class, 'update'])->name('agency.update');
    Route::delete('/agencias/{agency}', [AgencyController::class, 'destroy'])->name('agency.destroy');
});

// Configuración
Route::prefix('config')->name('config.')->group(function () {
    Route::get('/cartera', [ConfigController::class, 'cartera'])->name('cartera');
    Route::get('/control', [ConfigController::class, 'control'])->name('control');
    Route::get('/cargo', [ConfigController::class, 'cargo'])->name('cargo');
    Route::get('/modalidad', [ConfigController::class, 'modalidad'])->name('modalidad');
    Route::get('/feriados', [ConfigController::class, 'feriados'])->name('feriados');
    Route::get('/empresa', [ConfigController::class, 'empresa'])->name('empresa');
});

// Colaboradores
Route::prefix('colaboradores')->name('collab.')->group(function () {
    Route::get('/usuarios', [CollaboratorsController::class, 'users'])->name('users');
    Route::get('/cliente-proveedor', [CollaboratorsController::class, 'clientProvider'])->name('client_provider');

    // API Usuarios/Colaboradores
    Route::get('/usuarios/data', [CollaboratorController::class, 'list'])->name('users.data');
    Route::post('/usuarios', [CollaboratorController::class, 'store'])->name('users.store');
    Route::put('/usuarios/{collaborator}', [CollaboratorController::class, 'update'])->name('users.update');
    Route::delete('/usuarios/{collaborator}', [CollaboratorController::class, 'destroy'])->name('users.destroy');

    // API Clientes/Proveedores
    Route::get('/clientes/data', [ClientController::class, 'list'])->name('clients.data');
    Route::post('/clientes', [ClientController::class, 'store'])->name('clients.store');
    Route::put('/clientes/{client}', [ClientController::class, 'update'])->name('clients.update');
    Route::delete('/clientes/{client}', [ClientController::class, 'destroy'])->name('clients.destroy');
});

// Ubicacion (Departamentos/Provincias/Distritos)
Route::prefix('ubicacion')->group(function () {
    Route::get('/departamentos', [LocationController::class, 'departments']);
    Route::get('/provincias', [LocationController::class, 'provinces']);
    Route::get('/distritos', [LocationController::class, 'districts']);
});

// Config Ubigeo (página para pegar CSV e importar)
Route::get('/config/ubigeo', [ConfigController::class, 'ubigeo'])->name('config.ubigeo');
Route::post('/config/ubigeo/import', [LocationController::class, 'importFromCsvText'])->name('config.ubigeo.import');

// Solicitudes
Route::prefix('solicitud')->name('requests.')->group(function(){
    Route::get('/', [RequestController::class, 'create'])->name('create');
    Route::post('/', [RequestController::class, 'store'])->name('store');
});

