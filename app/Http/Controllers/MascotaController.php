<?php

namespace App\Http\Controllers;

use App\Models\Mascota;
use App\Models\Especie;
use Illuminate\Http\Request;

class MascotaController extends Controller
{
    // Listar todas las mascotas con su especie incluida
    public function index()
    {
        return response()->json(Mascota::with('especie')->get(), 200);
    }

    // Guardar una nueva mascota
    public function store(Request $request)
    {
        $request->validate([
            'nombre_mascota' => 'required|string|max:255',
            'edad' => 'required|integer|min:0',
            'id_especie' => 'required|exists:especies,id'
        ]);

        $mascota = Mascota::create($request->all());
        
        // Retornamos la mascota recién creada con su especie para que Vue la dibuje al instante
        return response()->json($mascota->load('especie'), 201);
    }

    // Eliminar una mascota
    public function destroy($id)
    {
        $mascota = Mascota::find($id);
        if (!$mascota) {
            return response()->json(['message' => 'No encontrada'], 404);
        }
        $mascota->delete();
        return response()->json(['message' => 'Eliminado con éxito'], 200);
    }

    // Listar las especies (para llenar el select/desplegable en Vue)
    public function getEspecies()
    {
        return response()->json(Especie::all(), 200);
    }
}