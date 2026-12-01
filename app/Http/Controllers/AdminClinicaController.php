<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\SolicitudOdontologo;
use App\Models\Paciente;
use App\Models\TipoProtesis;
use App\Models\Laboratorio;
use App\Models\Orden;
use App\Models\EstadoOrden;

class AdminClinicaController extends Controller
{
    public function index()
    {
        $usuario = auth()->user();

        abort_unless(
            $usuario->rol->nombre === 'administrador_clinica',
            403
        );

        $clinica = $usuario->clinicaAdministrada;

        abort_unless($clinica && $clinica->activo, 403);

        return view('clinica.index', compact('clinica'));
    }


    public function odontologos()
    {
        $clinica = $this->obtenerClinicaAdministrada();

        $solicitudes = $clinica->solicitudesOdontologos()
            ->with(['odontologo.usuario'])
            ->where('estado', 'pendiente')
            ->orderBy('fecha_solicitud', 'desc')
            ->get();

        $odontologos = $clinica->odontologos()
            ->with('usuario')
            ->get();

        return view('clinica.odontologos', compact(
            'clinica',
            'solicitudes',
            'odontologos'
        ));
    }


    public function aprobarOdontologo($id)
    {
        $clinica = $this->obtenerClinicaAdministrada();

        $solicitud = $clinica->solicitudesOdontologos()
            ->where('id_solicitud', $id)
            ->firstOrFail();

        abort_unless($solicitud->estado === 'pendiente', 409);

        $solicitud->update([
            'estado' => 'aprobada',
            'fecha_respuesta' => now(),
            'id_usuario_respuesta' => auth()->id(),
        ]);

        return redirect()
            ->route('admin.clinica.odontologos')
            ->with('success', 'Solicitud aprobada correctamente.');
    }

    public function rechazarOdontologo($id)
    {
        $clinica = $this->obtenerClinicaAdministrada();

        $solicitud = $clinica->solicitudesOdontologos()
            ->where('id_solicitud', $id)
            ->firstOrFail();

        abort_unless($solicitud->estado === 'pendiente', 409);

        $solicitud->update([
            'estado' => 'rechazada',
            'fecha_respuesta' => now(),
            'id_usuario_respuesta' => auth()->id(),
        ]);

        return redirect()
            ->route('admin.clinica.odontologos')
            ->with('success', 'Solicitud rechazada correctamente.');
    }

    public function retirarOdontologo($id)
    {
        $clinica = $this->obtenerClinicaAdministrada();

        $solicitud = $clinica->solicitudesOdontologos()
            ->where('id_solicitud', $id)
            ->firstOrFail();

        abort_unless($solicitud->estado === 'aprobada', 409);

        $solicitud->update([
            'estado' => 'retirada',
            'fecha_retiro' => now(),
            'id_usuario_retiro' => auth()->id(),
            'retirada_por' => 'clinica',
        ]);

        return redirect()
            ->route('admin.clinica.odontologos')
            ->with('success', 'Vínculo con el odontólogo retirado correctamente.');
    }

public function crearOrden()
{
    $clinica = $this->obtenerClinicaAdministrada();

    $pacientes = \App\Models\Paciente::with('usuario')
        ->orderBy('id_paciente', 'desc')
        ->get();

    $odontologos = $clinica->odontologos()
        ->with('usuario')
        ->get();

    $laboratorios = $clinica->laboratorios()
        ->orderBy('nombre')
        ->get();

    $tiposProtesis = \App\Models\TipoProtesis::orderBy('nombre')
        ->get();

    return view('clinica.ordenes.crear', compact(
        'clinica',
        'pacientes',
        'odontologos',
        'laboratorios',
        'tiposProtesis'
    ));
}

    private function obtenerClinicaAdministrada()
    {
        $usuario = auth()->user();

        abort_unless(
            $usuario->rol->nombre === 'administrador_clinica',
            403
        );

        $clinica = $usuario->clinicaAdministrada;

        abort_unless($clinica && $clinica->activo, 403);

        return $clinica;
    }

    public function guardarOrden(Request $request)
{
    $clinica = $this->obtenerClinicaAdministrada();

    $datos = $request->validate([
        'id_paciente' => 'required|integer',
        'id_odontologo' => 'required|integer',
        'id_protesis' => 'required|exists:tipo_protesis,id_protesis',
        'id_laboratorio' => 'required|integer',
        'fecha_entrega_estimada' => 'required|date|after_or_equal:today',
        'especificaciones' => 'nullable|string|max:5000',
    ]);

    abort_unless(
        \App\Models\Paciente::where('id_paciente', $datos['id_paciente'])
        ->exists(),
        403
    );

    abort_unless(
        $clinica->odontologos()
            ->where('odontologo.id_odontologo', $datos['id_odontologo'])
            ->exists(),
        403
    );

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

    Orden::create([
        'codigo' => $codigo,
        'especificaciones' => $datos['especificaciones'] ?? null,
        'fecha_ingreso' => now(),
        'fecha_entrega_estimada' => $datos['fecha_entrega_estimada'],
        'id_paciente' => $datos['id_paciente'],
        'id_odontologo' => $datos['id_odontologo'],
        'id_protesis' => $datos['id_protesis'],
        'id_laboratorio' => $datos['id_laboratorio'],
        'id_estado' => $estadoPendiente->id_estado,
        'id_clinica' => $clinica->id_clinica,
    ]);
    \App\Models\Historial::create([
    'id_orden' => $orden->id_orden,
    'id_estado' => $estadoPendiente->id_estado,
    'id_usuario' => auth()->id(),
    'fecha_cambio' => now(),
    'observacion' => 'Orden creada',
]);

    return redirect()
        ->route('admin.clinica')
        ->with('success', '¡La orden fue registrada correctamente!');
}

public function ordenes()
{
    $clinica = $this->obtenerClinicaAdministrada();

    $ordenes = \App\Models\Orden::with([
        'paciente.usuario',
        'odontologo.usuario',
        'tipoProtesis',
        'laboratorio',
        'estado'
    ])
    ->where('id_clinica', $clinica->id_clinica)
    ->orderBy('id_orden', 'desc')
    ->get();

    return view('clinica.ordenes.index', compact(
        'clinica',
        'ordenes'
    ));
}

public function detalleOrden($id)
{
    $clinica = $this->obtenerClinicaAdministrada();

    $orden = \App\Models\Orden::with([
        'paciente.usuario',
        'odontologo.usuario',
        'tipoProtesis',
        'laboratorio',
        'estado',
        'historiales.estado',
        'historiales.usuario'
    ])
    ->where('id_clinica', $clinica->id_clinica)
    ->where('id_orden', $id)
    ->firstOrFail();

    $historial = $orden->historiales()
        ->with(['estado', 'usuario'])
        ->orderBy('fecha_cambio', 'desc')
        ->get();

    $estados = \App\Models\EstadoOrden::orderBy('id_estado')->get();

    return view('clinica.ordenes.detalle', compact(
        'clinica',
        'orden',
        'historial',
        'estados',
    ));
}
public function actualizarEstado(Request $request, $id)
{
    $clinica = $this->obtenerClinicaAdministrada();

    $datos = $request->validate([
        'id_estado' => 'required|exists:estado_orden,id_estado',
        'observacion' => 'nullable|string|max:1000',
    ]);

    $orden = \App\Models\Orden::where('id_clinica', $clinica->id_clinica)
        ->where('id_orden', $id)
        ->firstOrFail();

    if ($orden->id_estado == $datos['id_estado']) {
        return back()->with('success', 'La orden ya tiene ese estado.');
    }

    \Illuminate\Support\Facades\DB::transaction(function () use ($orden, $datos) {

        $orden->update([
            'id_estado' => $datos['id_estado'],
        ]);

        \App\Models\Historial::create([
            'id_orden' => $orden->id_orden,
            'id_estado' => $datos['id_estado'],
            'id_usuario' => auth()->id(),
            'fecha_cambio' => now(),
            'observacion' => $datos['observacion'] ?? null,
        ]);
    });

    return back()->with('success', 'Estado actualizado correctamente.');
}
}
