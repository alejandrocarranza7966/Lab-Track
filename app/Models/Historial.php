<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Historial extends Model{
    protected $table = 'historial';

    protected $primaryKey = 'id_historial';

    public $timestamps = false;

    protected $fillable = [
        'id_orden',
        'id_estado',
        'id_usuario',
        'fecha_cambio',
        'observacion',
    ];

    protected function casts(): array{
        return [
            'fecha_cambio' => 'datetime',
        ];
    }

    public function orden(): BelongsTo{
        return $this->belongsTo(
            Orden::class,
            'id_orden',
            'id_orden'
        );
    }

    public function estado(): BelongsTo{
        return $this->belongsTo(
            EstadoOrden::class,
            'id_estado',
            'id_estado'
        );
    }

    public function usuario(): BelongsTo{
        return $this->belongsTo(
            Usuario::class,
            'id_usuario',
            'id_usuario'
        );
    }
}
