<?php

namespace App\Http\Controllers;

use App\Models\Dinosaurio;
use Illuminate\Http\Request;

class DinosaurioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
          $dinosaurios = Dinosaurio::all();
        return view('dinosaurios.index', compact('dinosaurios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dinosaurios.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|min:3|max:50',
            'especie' => 'required|string|min:3|max:50',
            'peso' => 'required|numeric|min:0',
            'peligro' => 'required|in:Bajo,Medio,Alto',
        ]);

        Dinosaurio::create($request->all());

        return redirect()->route('dinosaurios.index')->with('success', 'Dinosaurio creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Dinosaurio $dinosaurio)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Dinosaurio $dinosaurio)
    {
        return view('dinosaurios.edit', compact('dinosaurio'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Dinosaurio $dinosaurio)
    {
        $request->validate([
            'nombre' => 'required|string|min:3|max:50',
            'especie' => 'required|string|min:3|max:50',
            'peso' => 'required|numeric|min:0',
            'peligro' => 'required|in:Bajo,Medio,Alto',
        ]);

        $dinosaurio->update($request->all());

        return redirect()->route('dinosaurios.index')->with('success', 'Dinosaurio actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Dinosaurio $dinosaurio)
    {
        $dinosaurio->delete();
        return redirect()->route('dinosaurios.index');
    }
}
