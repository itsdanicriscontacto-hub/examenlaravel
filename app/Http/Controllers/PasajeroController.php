<?php

namespace App\Http\Controllers;

use App\Models\Pasajero;
use Illuminate\Http\Request;

class PasajeroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pasajeros = Pasajero::all();
        return view('pasajeros.index', compact('pasajeros'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pasajeros.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'email' => 'required|email|unique:pasajeros,email',
            'celular' => 'required|string|max:8',
            'tipo_pasajero' => 'required|in:Estudiante,Escolar,Discapacitado,Adulto Mayor,General',
        ]);

        Pasajero::create($data);
        return redirect()->route('pasajeros.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pasajero $pasajero)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pasajero $pasajero)
    {
        return view('pasajeros.edit', compact('pasajero'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pasajero $pasajero)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'email' => 'required|email|unique:pasajeros,email,' . $pasajero->id,
            'celular' => 'required|string|max:8',
            'tipo_pasajero' => 'required|in:Estudiante,Escolar,Discapacitado,Adulto Mayor,General',
        ]);

        $pasajero->update($data);
        return redirect()->route('pasajeros.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pasajero $pasajero)
    {
        $pasajero->delete();
        return redirect()->route('pasajeros.index');
    }
}
