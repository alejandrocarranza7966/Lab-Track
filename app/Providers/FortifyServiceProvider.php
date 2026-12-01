<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Laravel\Fortify\Actions\RedirectIfTwoFactorAuthenticatable;
use Laravel\Fortify\Fortify;
use App\Auth\LoginResponse;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void{
    $this->app->singleton(
        LoginResponseContract::class,
        LoginResponse::class
    );

    $this->app->singleton(
        \Laravel\Fortify\Contracts\RegisterResponse::class,
        \App\Auth\RegisterResponse::class
    );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {

    Fortify::createUsersUsing(CreateNewUser::class);
    Fortify::authenticateUsing(function (Request $request) {

    $usuario = Usuario::where('correo', $request->correo)->first();

    if (
        !$usuario ||
        !$usuario->activo ||
        !Hash::check($request->password, $usuario->contrasena)
    ) {
        return null;
    }

    if ($usuario->rol->nombre === 'administrador_clinica') {

        $clinica = $usuario->clinicaAdministrada;

        if (!$clinica || !$clinica->activo) {
            return null;
        }
    }

    return $usuario;
});

\Illuminate\Support\Facades\Log::info(
    'ESTADO DEL CALLBACK FORTIFY',
    [
        'registrado' => is_callable(Fortify::$authenticateUsingCallback),
    ]
);
RateLimiter::for('login', function (Request $request) {
    $throttleKey = Str::transliterate(
        Str::lower($request->input(Fortify::username()))
        . '|' . $request->ip()
    );

    return Limit::perMinute(5)->by($throttleKey);
});
}
}
