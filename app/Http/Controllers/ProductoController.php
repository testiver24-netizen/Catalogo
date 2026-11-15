<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index(Request $request)
{
    $totalProductos=Producto::count();
    $productos = Producto::with('categoria')
        ->when($request->filled('buscar'), fn ($q) =>
            $q->where(fn ($w) => $w
                ->where('nombre', 'like', '%' . $request->buscar . '%')
                ->orWhere('codigo', 'like', '%' . $request->buscar . '%')))
        ->when($request->filled('categoria_id'), fn ($q) =>
            $q->where('categoria_id', $request->categoria_id))
        ->latest()
        ->paginate(10)
        ->withQueryString();

    $categorias = Categoria::orderBy('nombre')->get();

    return view('admin.productos.index', compact('productos', 'categorias','totalProductos'));
}

    /**
     * Show the form for creating a new resource.
     */
   public function create()
{
    $categorias = Categoria::orderBy('nombre')->get();
    return view('admin.productos.create', compact('categorias'));
}
    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    $data = $request->validate([
        'categoria_id'  => 'nullable|integer|exists:categorias,id',
        'nombre'        => 'required|string|min:3|max:150',
        'codigo'        => 'nullable|string|max:50|unique:productos,codigo',
        'descripcion'   => 'nullable|string|max:1000',
        'precio_compra' => 'required|numeric|min:0',
        'precio_venta'  => 'required|numeric|min:0|gte:precio_compra',
        'stock'         => 'required|integer|min:0',
        'stock_minimo'  => 'nullable|integer|min:0',
        'estado'        => 'required|boolean',
        'imagen'        => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    // Guarda la imagen en storage/app/public/productos y devuelve la ruta
    $data['imagen'] = $request->file('imagen')->store('productos', 'public');

    Producto::create($data);

    return redirect()->route('admin.productos.index')
        ->with('success', 'Producto creado correctamente');
}

    /**
     * Display the specified resource.
     */
    public function show(Producto $producto)
    {
       $producto->load('categoria');

    return view('admin.productos.show', compact('producto'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Producto $producto)
{
    $categorias = Categoria::orderBy('nombre')->get();

    return view('admin.productos.edit', compact('producto', 'categorias'));
}

public function update(Request $request, Producto $producto)
{
    $data = $request->validate([
        'categoria_id'  => 'nullable|integer|exists:categorias,id',
        'nombre'        => 'required|string|min:3|max:150',
        'codigo'        => ['required', 'string', 'max:50', Rule::unique('productos', 'codigo')->ignore($producto->id)],
        'descripcion'   => 'nullable|string|max:1000',
        'precio_compra' => 'required|numeric|min:0',
        'precio_venta'  => 'required|numeric|min:0|gte:precio_compra',
        'stock'         => 'required|integer|min:0',
        'stock_minimo'  => 'nullable|integer|min:0',
        'estado'        => 'required|boolean',
        'imagen'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    if ($request->hasFile('imagen')) {
        // Borra la imagen anterior y guarda la nueva
        if ($producto->imagen) {
            Storage::disk('public')->delete($producto->imagen);
        }
        $data['imagen'] = $request->file('imagen')->store('productos', 'public');
    } else {
        // Si no subió nada, conserva la imagen actual
        unset($data['imagen']);
    }

    $producto->update($data);

    return redirect()->route('admin.productos.index')
        ->with('success', 'Producto actualizado correctamente');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Producto $producto)
{
    // Borra la imagen del disco
    if ($producto->imagen) {
        Storage::disk('public')->delete($producto->imagen);
    }

    $producto->delete();

    return redirect()->route('admin.productos.index')
        ->with('success', 'Producto eliminado correctamente');
}
}
