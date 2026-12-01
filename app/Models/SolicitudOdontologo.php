<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SolicitudOdontologo extends Model
{
    protected $table = 'solicitud_odontologo';

    protected $primaryKey = 'id_solicitud';

    public $timestamps = false;

    protected $fillable = [
        'id_odontologo',
        'id_clinica',
        'estado',
        'fecha_solicitud',
        'fecha_respuesta',
        'id_usuario_respuesta',
        'fecha_retiro',
        'id_usuario_retiro',
        'retirada_por',
    ];

    protected function casts(): array
    {
        return [
            'fecha_solicitud' => 'datetime',
            'fecha_respuesta' => 'datetime',
            'fecha_retiro' => 'datetime',
        ];
    }

    public function odontologo(): BelongsTo
    {
        return $this->belongsTo(
            Odontologo::class,
            'id_odontologo',
            'id_odontologo'
        );
    }

    public function clinica(): BelongsTo
    {
        return $this->belongsTo(
            Clinica::class,
            'id_clinica',
            'id_clinica'
        );
    }

    public function usuarioRespuesta(): BelongsTo
    {
        return $this->belongsTo(
            Usuario::class,
            'id_usuario_respuesta',
            'id_usuario'
        );
    }

    public function usuarioRetiro(): BelongsTo
    {
        return $this->belongsTo(
            Usuario::class,
            'id_usuario_retiro',
            'id_usuario'
        );
    }
}
