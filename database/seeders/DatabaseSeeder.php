<?php

namespace Database\Seeders;

use App\Models\Especie;
use App\Models\Mascota;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Cargamos especies de prueba
        $perro = Especie::create(['nombre_especie' => 'Perro']);
        $gato = Especie::create(['nombre_especie' => 'Gato']);
        $loro = Especie::create(['nombre_especie' => 'Loro']);

        // 2. Cargamos mascotas asociadas a esas especies
        Mascota::create(['nombre_mascota' => 'Firulais', 'edad' => 3, 'id_especie' => $perro->id]);
        Mascota::create(['nombre_mascota' => 'Garfield', 'edad' => 5, 'id_especie' => $gato->id]);
        Mascota::create(['nombre_mascota' => 'Paquito', 'edad' => 1, 'id_especie' => $loro->id]);
    }
}