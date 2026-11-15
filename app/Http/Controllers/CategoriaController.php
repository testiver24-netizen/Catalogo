<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
{
    $categorias = Categoria::withCount('productos')->latest()->get();
    return view('admin.categoria.index', compact('categorias'));
}

public function store(Request $request)
{
    $data = $request->validate([
        'nombre' => 'required|string|max:255|unique:categorias,nombre',
        'is_active' => 'required|boolean'
    ]);
    Categoria::create($data);

    return back()->with('success', 'Categoría creada');
}

public function update(Request $request, Categoria $categoria)
{
    $data = $request->validate([
        'nombre' => 'required|string|max:255|unique:categorias,nombre,' . $categoria->id,
         'is_active' => 'required|boolean'
    ]);
    $categoria->update($data);

    return back()->with('success', 'Categoría actualizada');
}

public function destroy(Categoria $categoria)
{
    if ($categoria->productos()->exists()) {
        return back()->with('error', 'No se puede eliminar: tiene productos asociados');
    }

    $categoria->delete();

    return back()->with('success', 'Categoría eliminada');
}
}
