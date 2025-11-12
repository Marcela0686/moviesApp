<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator; // Útil para validación

class MovieController extends Controller
{
    // ... otros métodos como index, store, show

    /**
     * Actualiza un registro de película específico.
     * Corresponde al método HTTP PUT.
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Movie  $movie (Inyección implícita del modelo por ID)
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, Movie $movie)
    {
        // 1. Opcional: Validar los datos de entrada
        $validator = Validator::make($request->all(), [
            'title' => 'required|max:255',
            'synopsis' => 'required',
            'year' => 'required|integer|min:1888',
            'cover' => 'nullable|url', // Asumiendo que 'cover' es una URL
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        // 2. Actualizar los campos del modelo con los datos validados
        $movie->update($request->all());

        // 3. Devolver la película actualizada y un código de éxito
        return response()->json([
            'message' => 'Película actualizada exitosamente.',
            'movie' => $movie
        ], 200); // Código 200 OK
    }

    /**
     * Elimina un registro de película específico.
     * Corresponde al método HTTP DELETE.
     * @param  \App\Models\Movie  $movie (Inyección implícita del modelo por ID)
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Movie $movie)
    {
        // 1. Eliminar el registro de la base de datos
        $movie->delete();

        // 2. Devolver un mensaje de éxito sin contenido
        return response()->json([
            'message' => 'Película eliminada exitosamente.'
        ], 204); // Código 204 No Content (Típico para DELETE exitoso)
    }

    // GET: obtener todos los registros
   
    public function index()
    {
        return response()->json(Movie::all());
    }

    // GET: obtener un registro por ID
    public function show($id)
    {
        $movie = Movie::find($id);

        if (!$movie) {
            return response()->json(['message' => 'Película no encontrada'], 404);
        }

        return response()->json($movie);
    }

    // POST: insertar un nuevo registro
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'synopsis' => 'required|string',
            'year' => 'required|integer',
            'cover' => 'nullable|string',
        ]);

        $movie = Movie::create($request->all());

        return response()->json([
            'message' => 'Película creada correctamente',
            'movie' => $movie
        ], 201);
    }
}