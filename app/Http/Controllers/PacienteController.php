<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Paciente;
use App\Models\Orden;

    class PacienteController extends Controller
    {
        private function obtenerPaciente()
        {
            abort_unless(
                auth()->user()->rol->nombre === 'paciente',
                403
            );

            return Paciente::where('id_usuario', auth()->id())
                ->with('usuario')
                ->firstOrFail();
        }


        public function index()
        {
            $paciente = $this->obtenerPaciente();

            $ordenes = Orden::with([
                'clinica',
                'odontologo.usuario',
                'tipoProtesis',
                'laboratorio',
                'estado',
                'historiales' => function ($query) {
                    $query->with('estado', 'usuario')
                        ->orderByDesc('fecha_cambio');
                },
            ])
            ->where('id_paciente', $paciente->id_paciente)
            ->orderBy('fecha_ingreso', 'desc')
            ->get();

            return view('paciente.index', compact(
                'paciente',
                'ordenes'
            ));
        }

        public function ordenes()
        {
            $paciente = $this->obtenerPaciente();

            $ordenes = Orden::with([
                'clinica',
                'odontologo.usuario',
                'tipoProtesis',
                'laboratorio',
                'estado',
                'historiales.estado',
                'historiales.usuario',
            ])
            ->where('id_paciente', $paciente->id_paciente)
            ->orderBy('fecha_ingreso', 'desc')
            ->get();

            return response()->json([
                'ordenes' => $ordenes,
            ]);
        }

        public function detalleOrden($id)
        {
            $paciente = $this->obtenerPaciente();

            $orden = Orden::with([
                'clinica',
                'odontologo.usuario',
                'tipoProtesis',
                'laboratorio',
                'estado',
                'historiales.estado',
                'historiales.usuario',
            ])
            ->where('id_paciente', $paciente->id_paciente)
            ->where('id_orden', $id)
            ->firstOrFail();

            return response()->json([
                'orden' => $orden,
                'historial' => $orden->historiales
                    ->sortByDesc('fecha_cambio')
                    ->values(),
            ]);
        }

        public function seguimiento($id)
        {
            return $this->detalleOrden($id);
        }

        public function notificaciones()
        {
            $this->obtenerPaciente();

            return response()->json([
                'notificaciones' => [],
                'mensaje' => 'La conexión de notificaciones está pendiente.',
            ]);
        }

        public function marcarNotificacionLeida($id)
        {
            $this->obtenerPaciente();

            return response()->json([
                'mensaje' => 'La función estará disponible cuando conectemos la tabla de notificaciones.',
            ], 501);
        }

        public function perfil()
        {
            $paciente = $this->obtenerPaciente();

            return response()->json([
                'paciente' => $paciente,
            ]);
        }

        public function actualizarPerfil(Request $request)
        {
            $paciente = $this->obtenerPaciente();

            $datos = $request->validate([
                'nombre' => 'required|string|max:100',
                'apellido' => 'required|string|max:100',
                'telefono' => 'nullable|string|max:20',
            ]);

            $paciente->usuario->update($datos);

            return response()->json([
                'mensaje' => 'Perfil actualizado correctamente.',
                'paciente' => $paciente->fresh()->load('usuario'),
            ]);
        }
    }
