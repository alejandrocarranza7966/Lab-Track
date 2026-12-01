<?php

namespace App\Auth;

use Laravel\Fortify\Contracts\RegisterResponse as RegisterResponseContract;

class RegisterResponse implements RegisterResponseContract
{
    public function toResponse($request)
    {
        $usuario = $request->user();

        $rol = $usuario->rol->nombre;

        $destino = match ($rol) {
            'odontologo' => '/odontologo',
            'paciente' => '/paciente',
            default => '/',
        };

        return redirect($destino);
    }
}
