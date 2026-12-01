<?php

namespace App\Http\Controllers;

use App\Models\Ajuste;
use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Http\Request;

class CatalogoController extends Controller
{
   public function index(Request $request)
{
    $ajustes = Ajuste::first();
    $productos = Producto::with('categoria')
        ->where('estado', true)
        ->whereHas('categoria', fn ($q) => $q->where('is_active', true))
        ->when($request->filled('categoria'), fn ($q) =>
            $q->where('categoria_id', $request->categoria))
        ->when($request->filled('buscar'), fn ($q) =>
            $q->where('nombre', 'like', '%' . $request->buscar . '%'))
        ->latest()
        ->paginate(12)
        ->withQueryString();

    $categorias = Categoria::where('is_active', true)
        ->orderBy('nombre')
        ->withCount(['productos' => fn ($q) => $q->where('estado', true)])
        ->get();

    return view('catalogo', compact('productos', 'categorias','ajustes'));
}
public function show(Producto $producto)
{
    $ajustes = Ajuste::first();

    // Productos relacionados (misma categoría, excluyendo el actual)
    $relacionados = Producto::where('categoria_id', $producto->categoria_id)
        ->where('id', '!=', $producto->id)
        ->where('stock', '>', 0)
        ->take(4)
        ->get();

    return view('producto-detalle', compact('producto', 'ajustes', 'relacionados'));
}
}

