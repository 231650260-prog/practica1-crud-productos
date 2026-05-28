<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    /**
     * 
     *  GET /api/productos
     */
    public function index()
    {
        $productos = Producto::all();
        return response()->json($productos, 200); // Código 200: OK
    }

    /**
     * 
     * POST /api/productos
     */
    public function store(Request $request)
    {
        // Validamos que los datos cumplan con los requisitos de la práctica
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0'
        ]);

        $producto = Producto::create($validated);

        return response()->json($producto, 201); // Código 201: Created
    }

   
    public function update(Request $request, $id)
    {
        // Buscamos si el producto existe
        $producto = Producto::find($id);

        if (!$producto) {
            return response()->json(['message' => 'Producto no encontrado'], 404); // Código 404: Not Found
        }

        // Validamos los datos nuevos
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0'
        ]);

        $producto->update($validated);

        return response()->json($producto, 200); // Código 200: OK
    }

   
    public function destroy($id)
    {
        $producto = Producto::find($id);

        if (!$producto) {
            return response()->json(['message' => 'Producto no encontrado'], 404); // Código 404: Not Found
        }

     
        $producto->delete();

        return response()->json(null, 204); // Código 204: No Content (eliminado con éxito sin retornar datos)
    }
}