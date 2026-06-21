<?php

namespace App\Http\Controllers;

use App\Models\Especie;
use Illuminate\Http\Request;

class EspecieController extends Controller
{
    // 1. Listar todas las especies existentes
    public function index()
    {
        return response()->json(Especie::all(), 200);
    }

    // 2. Guardar una nueva especie (ej. agregar "Conejo")
    public function store(Request $request)
    {
        $request->validate([
            // Validamos que sea obligatorio, texto y que NO se repita en la base de datos
            'nombre_especie' => 'required|string|max:255|unique:especies,nombre_especie'
        ]);

        $especie = Especie::create($request->all());
        
        return response()->json($especie, 201);
    }

    // 3. Eliminar una especie por su ID
    public function destroy($id)
    {
        $especie = Especie::find($id);
        
        if (!$especie) {
            return response()->json(['message' => 'Especie no encontrada'], 404);
        }

        $especie->delete();
        return response()->json(['message' => 'Especie eliminada con éxito'], 200);
    }
}