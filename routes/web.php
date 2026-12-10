
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminGeneralController;
use App\Http\Controllers\AdminClinicaController;
use App\Http\Controllers\OdontologoController;
use App\Http\Controllers\PacienteController;

Route::get('/', function () {
    return view('app');
});

Route::middleware('auth')->group(function () {

    Route::get('/admin-general', [AdminGeneralController::class, 'index'])
    ->name('admin.general');

    Route::post('/admin-general/clinicas', [AdminGeneralController::class, 'store'])
    ->name('admin.clinicas.store');

    Route::get('/admin-general/clinicas/{id}/editar', [AdminGeneralController::class, 'edit'])
    ->name('admin.clinicas.edit');

    Route::put('/admin-general/clinicas/{id}', [AdminGeneralController::class, 'update'])
    ->name('admin.clinicas.update');

    Route::patch('/admin-general/clinicas/{id}/estado', [AdminGeneralController::class, 'cambiarEstado'])
    ->name('admin.clinicas.estado');

    Route::get('/admin-clinica', [AdminClinicaController::class, 'index'])
    ->name('admin.clinica');

    Route::get('/admin-clinica/odontologos', [AdminClinicaController::class, 'odontologos'])
    ->name('admin.clinica.odontologos');

    Route::patch('/admin-clinica/odontologos/{id}/aprobar', [AdminClinicaController::class, 'aprobarOdontologo'])
    ->name('admin.clinica.odontologos.aprobar');

    Route::patch('/admin-clinica/odontologos/{id}/rechazar', [AdminClinicaController::class, 'rechazarOdontologo'])
    ->name('admin.clinica.odontologos.rechazar');

    Route::patch('/admin-clinica/odontologos/{id}/retirar', [AdminClinicaController::class, 'retirarOdontologo'])
    ->name('admin.clinica.odontologos.retirar');

    Route::get('/admin-clinica/ordenes', [AdminClinicaController::class, 'ordenes'])
    ->name('admin.clinica.ordenes');

    Route::get('/admin-clinica/ordenes/{id}', [AdminClinicaController::class, 'detalleOrden'])
    ->name('admin.clinica.ordenes.detalle');

    Route::patch('/admin-clinica/ordenes/{id}/estado', [AdminClinicaController::class, 'actualizarEstado'])
    ->name('admin.clinica.ordenes.estado');

    Route::get('/odontologo', [OdontologoController::class, 'index'])
    ->name('odontologo');

    Route::post('/odontologo/solicitar-vinculacion/{id}', [OdontologoController::class, 'solicitarVinculacion'])
    ->name('odontologo.solicitar-vinculacion');


Route::prefix('paciente')
    ->name('paciente.')
    ->controller(PacienteController::class)
    ->group(function () {

        Route::get('/', 'index')->name('index');

        Route::get('/ordenes', 'ordenes')->name('ordenes');

        Route::get('/ordenes/{id}', 'detalleOrden')->name('ordenes.detalle');

        Route::get('/ordenes/{id}/seguimiento', 'seguimiento')->name('seguimiento');

        Route::get('/notificaciones', 'notificaciones')->name('notificaciones');

        Route::post('/notificaciones/{id}/leer', 'marcarNotificacionLeida')
        ->name('notificaciones.leer');

        Route::get('/perfil', 'perfil')->name('perfil');

        Route::put('/perfil', 'actualizarPerfil')->name('perfil.actualizar');
    });

    Route::get('/odontologo/ordenes/crear', [OdontologoController::class, 'crearOrden'])
    ->name('odontologo.ordenes.crear');

    Route::post('/odontologo/ordenes', [OdontologoController::class, 'guardarOrden'])
    ->name('odontologo.ordenes.store');

    Route::get('/odontologo/clinicas/{id}/laboratorios', [OdontologoController::class, 'laboratoriosPorClinica'])
    ->name('odontologo.clinicas.laboratorios');

    Route::get('/admin-clinica/pacientes', [AdminClinicaController::class, 'pacientes'])
    ->name('admin.clinica.pacientes');
});
