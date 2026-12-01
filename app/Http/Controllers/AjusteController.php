<?php

namespace App\Http\Controllers;

use App\Models\Ajuste;
use Illuminate\Http\Request;

class AjusteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $ajuste = Ajuste::first();

        return view('admin.ajustes.index', compact('ajuste'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Ajuste $ajuste)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ajuste $ajuste)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
     public function update(Request $request)
    {
        $datos = $request->validate([
            'nombre_empresa' => 'required|string|max:150',
            'descripcion_slogan' => 'required|string|max:200',
            'whatsapp_numero' => 'required|string|max:20',
            'telefono' => 'required|string|max:20',
            'email' => 'required|email|max:50',
            'direccion' => 'nullable|string|max:200',
            'horario' => 'nullable|string|max:200',
            'whatsapp_url' => 'nullable|string|max:200',
            'facebook_url' => 'nullable|string|max:200',
            'mapaSrc' => 'nullable|string',
        ]);

        $ajuste = Ajuste::first();

        if ($ajuste) {
            $ajuste->update($datos);
        } else {
            Ajuste::create($datos);
        }

        return redirect()
            ->route('admin.ajustes.index')
            ->with('success', 'Los ajustes se guardaron correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ajuste $ajuste)
    {
        //
    }
}
