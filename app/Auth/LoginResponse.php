<?php

namespace App\Auth;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
   
public function toResponse($request)
{
    $usuario = $request->user();

    \Illuminate\Support\Facades\Log::info(
        'REDIRECCION LOGIN',
        [
            'usuario_id' => $usuario?->id_usuario,
            'rol' => $usuario?->rol?->nombre,
            'sesion_activa' => auth()->check(),
        ]
    );

    $rol = $usuario->rol->nombre;

    $destino = match ($rol) {
        'administrador_general' => '/admin-general',
        'administrador_clinica' => '/admin-clinica',
        'odontologo' => '/odontologo',
        'paciente' => '/paciente.index',
        default => '/',
    };

    return redirect($destino);
}

}
