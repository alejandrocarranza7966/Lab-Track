<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class ClinicaLaboratorio extends Pivot{
    protected $table = 'clinica_laboratorio';

    public $timestamps = false;

    public $incrementing = false;

    protected $fillable = [
        'id_clinica',
        'id_laboratorio',
    ];
}
