<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Http\Request;

class CatalogoController extends Controller
{
   public function index(Request $request)
{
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

    return view('catalogo', compact('productos', 'categorias'));
}
}

