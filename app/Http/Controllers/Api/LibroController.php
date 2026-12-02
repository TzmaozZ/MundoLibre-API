<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Libro;
use Illuminate\Http\Request;

class LibroController extends Controller
{
    public function index(Request $request)
    {
        $query = Libro::with('categoria');

        if ($request->filled('categoria_id')) {
            $query->where('categoria_id', $request->categoria_id);
        }

        if ($request->filled('buscar')) {
            $termino = $request->buscar;
            $query->where(function ($q) use ($termino) {
                $q->where('titulo', 'like', "%{$termino}%")
                  ->orWhere('autor', 'like', "%{$termino}%");
            });
        }

        return response()->json($query->get(), 200);
    }

    public function show($id)
    {
        $libro = Libro::with('categoria')->find($id);

        if (!$libro) {
            return response()->json(['message' => 'Libro no encontrado'], 404);
        }

        return response()->json($libro, 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'categoria_id' => 'required|integer|exists:categorias,id',
            'titulo' => 'required|string|max:180',
            'autor' => 'required|string|max:150',
            'descripcion' => 'nullable|string',
            'imagen' => 'nullable|string|max:255',
            'precio' => 'required|integer|min:1',
            'stock' => 'required|integer|min:0',
        ]);

        $libro = Libro::create($validated);
        $libro->load('categoria');

        return response()->json([
            'message' => 'Libro registrado correctamente',
            'data' => $libro,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $libro = Libro::find($id);

        if (!$libro) {
            return response()->json(['message' => 'Libro no encontrado'], 404);
        }

        $validated = $request->validate([
            'categoria_id' => 'sometimes|required|integer|exists:categorias,id',
            'titulo' => 'sometimes|required|string|max:180',
            'autor' => 'sometimes|required|string|max:150',
            'descripcion' => 'nullable|string',
            'imagen' => 'nullable|string|max:255',
            'precio' => 'sometimes|required|integer|min:1',
            'stock' => 'sometimes|required|integer|min:0',
        ]);

        $libro->update($validated);
        $libro->load('categoria');

        return response()->json([
            'message' => 'Libro actualizado correctamente',
            'data' => $libro,
        ], 200);
    }

    public function destroy($id)
    {
        $libro = Libro::find($id);

        if (!$libro) {
            return response()->json(['message' => 'Libro no encontrado'], 404);
        }

        $libro->delete();

        return response()->json([
            'message' => 'Libro eliminado correctamente',
        ], 200);
    }
}