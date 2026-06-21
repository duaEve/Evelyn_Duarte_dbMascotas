<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Especie extends Model
{
    // Le indicamos el nombre real de la tabla en phpMyAdmin
    protected $table = 'especies';

    // Campos que permitimos que se llenen desde el formulario
    protected $fillable = ['nombre_especie'];

    // Relación: Una especie (ej. Perro) tiene muchas mascotas
    public function mascotas(): HasMany
    {
        return $this->hasMany(Mascota::class, 'id_especie');
    }
}

