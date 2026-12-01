<?php

namespace App\Actions\Fortify;

use App\Models\Usuario;
use App\Models\Paciente;
use App\Models\Odontologo;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    public function create(array $input): Usuario
    {
        $rol = $input['role'] ?? null;

        if (!in_array($rol, ['paciente', 'odontologo'], true)) {
            throw ValidationException::withMessages([
                'role' => 'El tipo de cuenta seleccionado no es válido.',
            ]);
        }

        $tablaDocumento = $rol === 'paciente'
            ? 'paciente'
            : 'odontologo';

        Validator::make($input, [
            'nombre' => ['required', 'string', 'max:255'],
            'apellido' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255',
                'unique:usuario,correo'],
            'phone' => ['required', 'string', 'max:20'],
            'document' => [
                'required',
                'string',
                'max:50',
                "unique:{$tablaDocumento},documento",
            ],
            'password' => ['required', 'string', 'min:8'],
        ], [
            'email.unique' => 'Este correo ya está registrado.',
            'document.unique' => 'Este documento ya está registrado.',
        ])->validate();

        return DB::transaction(function () use ($input, $rol) {

            $usuario = Usuario::create([
                'nombre' => trim($input['nombre']),
                'apellido' => trim($input['apellido']),
                'correo' => strtolower(trim($input['email'])),
                'telefono' => trim($input['phone']),
                'contrasena' => Hash::make($input['password']),
                'id_rol' => $rol === 'paciente' ? 4 : 3,
                'activo' => true,
            ]);

            if ($rol === 'paciente') {
                Paciente::create([
                    'id_usuario' => $usuario->id_usuario,
                    'documento' => trim($input['document']),
                ]);
            } else {
                Odontologo::create([
                    'id_usuario' => $usuario->id_usuario,
                    'documento' => trim($input['document']),
                ]);
            }

            return $usuario;
        });
    }
}
