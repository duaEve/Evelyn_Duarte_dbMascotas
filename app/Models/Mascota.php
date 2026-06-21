<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Mascota extends Model
{
    protected $table = 'mascotas';

    // Campos obligatorios 
    protected $fillable = ['nombre_mascota', 'edad', 'id_especie'];

    // Relación: Una mascota pertenece a una sola especie
    public function especie(): BelongsTo
    {
        return $this->belongsTo(Especie::class, 'id_especie');
    }
}
