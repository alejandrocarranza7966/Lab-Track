<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Clinica;
use App\Models\SolicitudOdontologo;

class OdontologoController extends Controller{

public function index()
{
    $usuario = auth()->user();

    abort_unless(
        $usuario->rol->nombre === 'odontologo',
        403
    );

    $odontologo = $usuario->odontologo;

    abort_unless($odontologo, 403);


    $clinicas = Clinica::where('activo', true)
        ->orderBy('nombre')
        ->get();


    $solicitudes = $odontologo->solicitudes()
        ->with('clinica')
        ->orderBy('fecha_solicitud', 'desc')
        ->get();


    $clinicasVinculadas = $odontologo->clinicas()
        ->orderBy('nombre')
        ->get();


    $ordenes = $odontologo->ordenes()
        ->with([
            'paciente',
            'clinica',
            'estado',
            'tipoProtesis'
        ])
        ->orderByDesc('fecha_ingreso')
        ->get();

    return view('odontologo.index', compact(
        'odontologo',
        'clinicas',
        'solicitudes',
        'clinicasVinculadas',
        'ordenes'
    ));
}

public function solicitarVinculacion($id)
{
    $usuario = auth()->user();

    abort_unless(
        $usuario->rol->nombre === 'odontologo',
        403
    );

    $odontologo = $usuario->odontologo;

    abort_unless($odontologo, 403);

    // Comprobar que la clínica exista y esté activa
    $clinica = Clinica::where('activo', true)
        ->where('id_clinica', $id)
        ->firstOrFail();

    // Comprobar si ya existe una solicitud pendiente
    $pendiente = $odontologo->solicitudes()
        ->where('id_clinica', $clinica->id_clinica)
        ->where('estado', 'pendiente')
        ->exists();

    if ($pendiente) {
        return back()->with(
            'error',
            'Ya tienes una solicitud pendiente para esta clínica.'
        );
    }

    // Comprobar si ya tiene una vinculación aprobada
    $vinculado = $odontologo->clinicas()
        ->where('clinica.id_clinica', $clinica->id_clinica)
        ->exists();

    if ($vinculado) {
        return back()->with(
            'error',
            'Ya tienes una vinculación activa con esta clínica.'
        );
    }

    // Crear solicitud
    SolicitudOdontologo::create([
        'id_odontologo' => $odontologo->id_odontologo,
        'id_clinica' => $clinica->id_clinica,
        'estado' => 'pendiente',
        'fecha_solicitud' => now(),
    ]);

    return redirect()
        ->route('odontologo')
        ->with('success', '¡Tu solicitud de vinculación fue enviada correctamente!');
}


}
