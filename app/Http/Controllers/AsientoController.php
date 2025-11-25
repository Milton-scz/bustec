<?php

namespace App\Http\Controllers;

use App\Models\Asiento;
use App\Models\Vehiculo;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AsientoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $asientos = Asiento::with('vehiculo')->paginate(10);
        $vehiculos = Vehiculo::all();

        return Inertia::render('GestionarVehiculos/Asientos/index', [
            'asientos' => $asientos,
            'vehiculos' => $vehiculos,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $vehiculos = Vehiculo::all();

        return Inertia::render('GestionarVehiculos/Asientos/create', [
            'vehiculos' => $vehiculos,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
  public function store(Request $request)
{
    $request->validate([
        'vehiculo_id' => 'required|exists:vehiculos,id',
        'numero' => 'required|integer|min:1',
        'estado' => 'required|integer|in:0,1',
        'tipo' => 'required|string|max:50',
    ]);

    Asiento::create($request->only(['vehiculo_id','numero','estado','tipo']));

    return redirect()->route('admin.asientos')->with('success', 'Asiento creado exitosamente.');
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Asiento $asiento)
    {
        $vehiculos = Vehiculo::all();

        return Inertia::render('GestionarAsientos/Asientos/edit', [
            'asiento' => $asiento,
            'vehiculos' => $vehiculos,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, Asiento $asiento)
{
    $request->validate([
        'vehiculo_id' => 'required|exists:vehiculos,id',
        'numero' => 'required|integer|min:1',
        'estado' => 'required|integer|in:0,1',
        'tipo' => 'required|string|max:50',
    ]);

    $asiento->update($request->only(['vehiculo_id','numero','estado','tipo']));

    return redirect()->route('admin.asientos')->with('success', 'Asiento actualizado exitosamente.');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Asiento $asiento)
    {
        $asiento->delete();

        return redirect()->route('admin.asientos.index')->with('success', 'Asiento eliminado exitosamente.');
    }
}
