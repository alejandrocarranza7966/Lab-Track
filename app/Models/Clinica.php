<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Clinica extends Model
{
    protected $table = 'clinica';

    protected $primaryKey = 'id_clinica';

    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'nit',
        'direccion',
        'telefono',
        'id_administrador',
        'activo'
    ];

    public function administrador(): BelongsTo
    {
        return $this->belongsTo(
            Usuario::class,
            'id_administrador',
            'id_usuario'
        );
    }

    public function odontologos(): BelongsToMany
    {
        return $this->belongsToMany(
            Odontologo::class,
            'solicitud_odontologo',
            'id_clinica',
            'id_odontologo',
            'id_clinica',
            'id_odontologo'
        )
        ->wherePivot('estado', 'aprobada')
        ->withPivot([
            'id_solicitud',
            'estado',
            'fecha_solicitud',
            'fecha_respuesta',
            'id_usuario_respuesta',
            'fecha_retiro',
            'id_usuario_retiro',
            'retirada_por',
        ]);
    }

    public function solicitudesOdontologos(): HasMany
    {
        return $this->hasMany(
            SolicitudOdontologo::class,
            'id_clinica',
            'id_clinica'
        );
    }

    public function pacientes(): HasMany
    {
        return $this->hasMany(
            Paciente::class,
            'id_clinica',
            'id_clinica'
        );
    }

    public function laboratorios(): BelongsToMany
    {
        return $this->belongsToMany(
            Laboratorio::class,
            'clinica_laboratorio',
            'id_clinica',
            'id_laboratorio'
        )->using(ClinicaLaboratorio::class);
    }
    protected function casts(): array{
    return [
        'activo' => 'boolean',
    ];
}
}

