<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Odontologo extends Model
{
    protected $table = 'odontologo';

    protected $primaryKey = 'id_odontologo';

    public $timestamps = false;

    protected $fillable = [
        'id_usuario',
        'documento',
        'especialidad',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(
            Usuario::class,
            'id_usuario',
            'id_usuario'
        );
    }

    public function solicitudes(): HasMany
    {
        return $this->hasMany(
            SolicitudOdontologo::class,
            'id_odontologo',
            'id_odontologo'
        );
    }

    public function clinicas(): BelongsToMany
    {
        return $this->belongsToMany(
            Clinica::class,
            'solicitud_odontologo',
            'id_odontologo',
            'id_clinica',
            'id_odontologo',
            'id_clinica'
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

    public function ordenes(): HasMany
    {
        return $this->hasMany(
            Orden::class,
            'id_odontologo',
            'id_odontologo'
        );
    }
}
