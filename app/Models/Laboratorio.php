<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Laboratorio extends Model{
    protected $table = 'laboratorio';

    protected $primaryKey = 'id_laboratorio';

    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'nit',
        'direccion',
    ];

    public function clinicas(): BelongsToMany{
    return $this->belongsToMany(
        Clinica::class,
        'clinica_laboratorio',
        'id_laboratorio',
        'id_clinica'
    )->using(ClinicaLaboratorio::class);
    }

    public function ordenes(): HasMany{
        return $this->hasMany(
            Orden::class,
            'id_laboratorio',
            'id_laboratorio'
        );
    }
}

