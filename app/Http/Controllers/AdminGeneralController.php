<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\Clinica;
use App\Models\Usuario;
use App\Models\Rol;
use App\Models\Orden;

class AdminGeneralController extends Controller
{
    public function index()
    {
        return view('admin.general', [
            'totalClinicas' => Clinica::count(),
            'totalUsuarios' => Usuario::count(),
            'totalOrdenes' => Orden::count(),
            'clinicas' => Clinica::with('administrador')->get()
        ]);
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:150',
            'nit' => 'required|string|max:30|unique:clinica,nit',
            'direccion' => 'required|string|max:200',
            'telefono' => 'required|string|max:20',
            'nombre_admin' => 'required|string|max:100',
            'apellido_admin' => 'required|string|max:100',
            'correo' => 'required|email|unique:usuario,correo',
            'contrasena' => 'required|string|min:8|confirmed',
        ]);

        DB::transaction(function () use ($datos) {
            $rol = Rol::where('nombre', 'administrador_clinica')
                ->firstOrFail();

            $usuario = Usuario::create([
                'nombre' => $datos['nombre_admin'],
                'apellido' => $datos['apellido_admin'],
                'correo' => $datos['correo'],
                'contrasena' => Hash::make($datos['contrasena']),
                'id_rol' => $rol->id_rol,
                'activo' => true,
            ]);

            Clinica::create([
                'nombre' => $datos['nombre'],
                'nit' => $datos['nit'],
                'direccion' => $datos['direccion'],
                'telefono' => $datos['telefono'],
                'id_administrador' => $usuario->id_usuario,
            ]);
        });

        return redirect()->route('admin.general')
            ->with('success', 'Clínica registrada correctamente.');
    }

    public function edit($id)
    {
        $clinica = Clinica::findOrFail($id);

        return view('admin.clinicas.edit', compact('clinica'));
    }

    public function update(Request $request, $id)
    {
        $clinica = Clinica::findOrFail($id);

        $datos = $request->validate([
            'nombre' => 'required|string|max:150',
            'nit' => 'required|string|max:30|unique:clinica,nit,' . $id . ',id_clinica',
            'direccion' => 'required|string|max:200',
            'telefono' => 'required|string|max:20',
        ]);

        $clinica->update($datos);

        return redirect()->route('admin.general')
            ->with('success', 'Clínica actualizada correctamente.');
    }

    public function cambiarEstado($id)
    {
        $clinica = Clinica::findOrFail($id);

        $clinica->activo = !$clinica->activo;
        $clinica->save();

        $mensaje = $clinica->activo
            ? 'La clínica ha sido activada correctamente.'
            : 'La clínica ha sido desactivada correctamente.';

        return redirect()->route('admin.general')
            ->with('success', $mensaje);
    }

}
