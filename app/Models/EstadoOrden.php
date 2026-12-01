<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EstadoOrden extends Model{
    protected $table = 'estado_orden';

    protected $primaryKey = 'id_estado';

    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'descripcion',
    ];

    public function ordenes(): HasMany{
        return $this->hasMany(
            Orden::class,
            'id_estado',
            'id_estado'
        );
    }

    public function historiales(): HasMany{
        return $this->hasMany(
            Historial::class,
            'id_estado',
            'id_estado'
        );
    }
}
