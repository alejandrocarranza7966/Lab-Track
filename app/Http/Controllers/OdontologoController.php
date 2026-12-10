<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Clinica;
use App\Models\SolicitudOdontologo;
use Illuminate\Support\Facades\DB;
use App\Models\Paciente;
use App\Models\TipoProtesis;
use App\Models\Orden;
use App\Models\EstadoOrden;
use App\Models\Historial;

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
        'paciente.usuario',
        'clinica',
        'estado',
        'tipoProtesis',
        'laboratorio',
        'historiales.estado',
        'historiales.usuario'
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

    $clinica = Clinica::where('activo', true)
        ->where('id_clinica', $id)
        ->firstOrFail();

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

    $vinculado = $odontologo->clinicas()
        ->where('clinica.id_clinica', $clinica->id_clinica)
        ->exists();

    if ($vinculado) {
        return back()->with(
            'error',
            'Ya tienes una vinculación activa con esta clínica.'
        );
    }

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
public function crearOrden()
{
    $usuario = auth()->user();

    abort_unless($usuario->rol->nombre === 'odontologo', 403);

    $odontologo = $usuario->odontologo;

    abort_unless($odontologo, 403);

    $clinicas = $odontologo->clinicas()
        ->where('clinica.activo', true)
        ->orderBy('nombre')
        ->get();

    abort_if($clinicas->isEmpty(), 403, 'No tienes clínicas vinculadas.');

    $pacientes = Paciente::with('usuario')
        ->orderByDesc('id_paciente')
        ->get();

    $tiposProtesis = TipoProtesis::orderBy('nombre')->get();

    return view('odontologo.ordenes.crear', compact(
        'odontologo',
        'clinicas',
        'pacientes',
        'tiposProtesis'
    ));
}


public function laboratoriosPorClinica($id)
{
    $usuario = auth()->user();

    abort_unless($usuario->rol->nombre === 'odontologo', 403);

    $odontologo = $usuario->odontologo;

    abort_unless($odontologo, 403);

    $clinica = $odontologo->clinicas()
        ->where('clinica.id_clinica', $id)
        ->where('clinica.activo', true)
        ->firstOrFail();

    return response()->json(
        $clinica->laboratorios()
            ->orderBy('nombre')
            ->get(['laboratorio.id_laboratorio', 'laboratorio.nombre'])
    );
}


public function guardarOrden(Request $request)
{
    $usuario = auth()->user();

    abort_unless($usuario->rol->nombre === 'odontologo', 403);

    $odontologo = $usuario->odontologo;

    abort_unless($odontologo, 403);

    $datos = $request->validate([
        'id_paciente' => 'required|integer|exists:paciente,id_paciente',
        'id_clinica' => 'required|integer|exists:clinica,id_clinica',
        'id_protesis' => 'required|exists:tipo_protesis,id_protesis',
        'id_laboratorio' => 'required|integer|exists:laboratorio,id_laboratorio',
        'fecha_entrega_estimada' => 'required|date|after_or_equal:today',
        'especificaciones' => 'nullable|string|max:5000',
    ]);

    $clinica = $odontologo->clinicas()
        ->where('clinica.id_clinica', $datos['id_clinica'])
        ->where('clinica.activo', true)
        ->firstOrFail();

    abort_unless(
        $clinica->laboratorios()
            ->where('laboratorio.id_laboratorio', $datos['id_laboratorio'])
            ->exists(),
        403
    );

    $estadoPendiente = EstadoOrden::whereRaw(
        'LOWER(nombre) = ?',
        ['pendiente']
    )->firstOrFail();

    do {
        $codigo = 'ORD-' . now()->format('YmdHis') . '-' . random_int(100, 999);
    } while (Orden::where('codigo', $codigo)->exists());

    DB::transaction(function () use (
        $datos,
        $odontologo,
        $clinica,
        $estadoPendiente,
        $codigo
    ) {
        $orden = Orden::create([
            'codigo' => $codigo,
            'especificaciones' => $datos['especificaciones'] ?? null,
            'fecha_ingreso' => now(),
            'fecha_entrega_estimada' => $datos['fecha_entrega_estimada'],
            'id_paciente' => $datos['id_paciente'],
            'id_odontologo' => $odontologo->id_odontologo,
            'id_protesis' => $datos['id_protesis'],
            'id_laboratorio' => $datos['id_laboratorio'],
            'id_estado' => $estadoPendiente->id_estado,
            'id_clinica' => $clinica->id_clinica,
        ]);

        Historial::create([
            'id_orden' => $orden->id_orden,
            'id_estado' => $estadoPendiente->id_estado,
            'id_usuario' => auth()->id(),
            'fecha_cambio' => now(),
            'observacion' => 'Orden creada por el odontólogo',
        ]);
    });

    return redirect()
        ->route('odontologo')
        ->with('success', '¡La orden fue registrada correctamente!');
}

}
