<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Orden extends Model
{
    protected $table = 'orden';

    protected $primaryKey = 'id_orden';

    public $timestamps = false;

    protected $fillable = [
        'codigo',
        'especificaciones',
        'fecha_ingreso',
        'fecha_entrega_estimada',
        'fecha_entrega_real',
        'id_paciente',
        'id_odontologo',
        'id_protesis',
        'id_laboratorio',
        'id_estado',
        'id_clinica',
    ];

    protected function casts(): array
    {
        return [
            'fecha_ingreso' => 'datetime',
            'fecha_entrega_estimada' => 'date',
            'fecha_entrega_real' => 'date',
        ];
    }

    public function paciente(): BelongsTo
    {
        return $this->belongsTo(
            Paciente::class,
            'id_paciente',
            'id_paciente'
        );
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

    public function tipoProtesis(): BelongsTo
    {
        return $this->belongsTo(
            TipoProtesis::class,
            'id_protesis',
            'id_protesis'
        );
    }

    public function laboratorio(): BelongsTo
    {
        return $this->belongsTo(
            Laboratorio::class,
            'id_laboratorio',
            'id_laboratorio'
        );
    }

    public function estado(): BelongsTo
    {
        return $this->belongsTo(
            EstadoOrden::class,
            'id_estado',
            'id_estado'
        );
    }

    public function historiales(): HasMany
    {
        return $this->hasMany(
            Historial::class,
            'id_orden',
            'id_orden'
        );
    }
}
