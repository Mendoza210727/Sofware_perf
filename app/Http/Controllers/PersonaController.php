<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Persona;

class PersonaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render(
            'Persona/Index',
            [
                'personas'=>Persona::all()
            ]
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render(
            'Persona/Form',
            [
                'persona' => null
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
            'apellido' => 'required|string|max:255',
            'edad' => 'required|integer|min:0'      
        ]);
        Persona::create($request-only(
            [
                'nombre',
                'apellido',
                'edad', 
            ]
        ));
        return redirect()->route('personas.index')->with('Success','Persona creada correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Persona $persona)
    {
        return Inertia::render(
            'Persona/Form',
            [
                'persona'=> $persona
            ]
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,  Persona $persona)
    {
        $request->validate(
            [
                'nombre' =>'required|string|max:255',
                'apellido'=> 'required|string|max:255',
                'edad'=> 'required|integer|min:1'

            ]
        );
        $persona->update($request->only(
            [
                'nombre',
                'apellido',
                'edad'
            ]
            ));
        return  redirect()->route('personas.index')->with('Success', 'persona actualizada correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Persona $persona)
    {
        $persona->delete();
        return redirect()->route('personas.index')->with('Success', 'Persona eliminada correctamente');
    }
}
