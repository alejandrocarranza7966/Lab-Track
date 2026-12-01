<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Usuario extends Authenticatable
{
    protected $table = 'usuario';

    protected $primaryKey = 'id_usuario';

    public $timestamps = true;

    protected $fillable = [
        'nombre',
        'apellido',
        'correo',
        'telefono',
        'contrasena',
        'id_rol',
        'activo',
    ];

    protected $hidden = [
        'contrasena',
    ];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
        ];
    }

    public function getAuthPassword(): string
    {
        return $this->contrasena;
    }

    public function getEmailForPasswordReset(): string
    {
        return $this->correo;
    }

    public function rol(): BelongsTo
    {
        return $this->belongsTo(
            Rol::class,
            'id_rol',
            'id_rol'
        );
    }

    public function paciente(): HasOne
    {
        return $this->hasOne(
            Paciente::class,
            'id_usuario',
            'id_usuario'
        );
    }

    public function odontologo(): HasOne
    {
        return $this->hasOne(
            Odontologo::class,
            'id_usuario',
            'id_usuario'
        );
    }

    public function clinicaAdministrada(): HasOne
    {
        return $this->hasOne(
            Clinica::class,
            'id_administrador',
            'id_usuario'
        );
    }

    public function historiales(): HasMany
    {
        return $this->hasMany(
            Historial::class,
            'id_usuario',
            'id_usuario'
        );
    }

    public function solicitudesRespondidas(): HasMany
    {
        return $this->hasMany(
            SolicitudOdontologo::class,
            'id_usuario_respuesta',
            'id_usuario'
        );
    }

    public function solicitudesRetiradas(): HasMany
    {
        return $this->hasMany(
            SolicitudOdontologo::class,
            'id_usuario_retiro',
            'id_usuario'
        );
    }
}
