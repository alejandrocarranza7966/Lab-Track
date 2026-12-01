<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipoProtesis extends Model{
    protected $table = 'tipo_protesis';

    protected $primaryKey = 'id_protesis';

    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'tiempo_estimado_dias',
    ];

    public function ordenes(): HasMany{
        return $this->hasMany(
            Orden::class,
            'id_protesis',
            'id_protesis'
        );
    }
}
