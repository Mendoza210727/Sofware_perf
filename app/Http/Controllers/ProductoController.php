<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render(
            'Productos/Index',
            [
                'productos'=> Producto::all()
            ]
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render(
            'Productos/Form',
            [
                'producto' => null
            ]
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'nombre' => 'required|string|max:255',
        'precio' => 'required|numeric|min:0',
        'stock' => 'required|integer|min:0'
    ]);

    Producto::create($request->only('nombre','precio','stock'));

    return redirect()->route('productos.index')->with('success','Producto creado');
    }

    /**
     * Display the specified resource.
     */
   // public function show(Producto $producto)
    //{
        //
    //}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Producto $producto)
    {
        return Inertia::render(
            'Productos/Form',
            [
                'producto' => $producto
            ]
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Producto $producto)
    {
        $request->validate(
            [
                'nombre'=>'required|string|max:255',
                'precio'=>'required|numeric|min:0',
                'stock'=>'required|integer|min:0'
            ]
        );
        $producto->update($request->only('nombre','precio','stock'));
        return redirect()->route('productos.index')->with('success', 'Producto actualizado');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Producto $producto)
    {
        $producto->delete();
        return redirect()->route('productos.index')->with('success', 'Eliminado correctamente');
    }
}
