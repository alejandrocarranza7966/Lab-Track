<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Paciente extends Model
{
    protected $table = 'paciente';

    protected $primaryKey = 'id_paciente';

    public $timestamps = false;

    protected $fillable = [
        'id_usuario',
        'documento',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(
            Usuario::class,
            'id_usuario',
            'id_usuario'
        );
    }

    public function ordenes(): HasMany
    {
        return $this->hasMany(
            Orden::class,
            'id_paciente',
            'id_paciente'
        );
    }
}
