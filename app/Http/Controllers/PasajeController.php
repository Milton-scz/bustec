<?php

namespace App\Http\Controllers;

use App\Models\Pasaje;
use App\Models\Viaje;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PasajeController extends Controller
{
    public function index()
    {
        $pasajes = Pasaje::with(['venta', 'viaje.ruta.origen', 'viaje.ruta.destino', 'asiento'])->paginate(10);

        return Inertia::render('GestionarViajes/Pasajes/index', [
            'pasajes' => $pasajes,
        ]);
    }

public function create()
{
    // Traer todos los viajes con:
    // - su vehículo
    // - solo los asientos que NO estén en ningún pasaje
    // - su ruta y el destino asociado
    $viajes = Viaje::with([
        'vehiculo.asientos' => function ($query) {
            $query->whereDoesntHave('pasaje');
        },
        'ruta.destino'
    ])->get();

    return Inertia::render('GestionarViajes/Pasajes/create', [
        'viajes' => $viajes,
    ]);
}




    public function store(Request $request)
    {
       // dd($request->all());
        $validated = $request->validate([
            'venta_id' => 'nullable|exists:ventas,id',
            'viaje_id' => 'required|exists:viajes,id',
            'asiento_id' => 'required|exists:asientos,id',
            'precio' => 'required|numeric|min:0',
            'estado' => 'required|integer|in:0,1',
        ]);

        Pasaje::create($validated);

        return redirect()->route('admin.pasajes')->with('success', 'Pasaje creado exitosamente.');
    }

    public function edit(Pasaje $pasaje)
    {
        return Inertia::render('GestionarPasajes/Pasajes/edit', [
            'pasaje' => $pasaje,
        ]);
    }

    public function update(Request $request, Pasaje $pasaje)
    {
        $validated = $request->validate([
            'venta_id' => 'required|exists:ventas,id',
            'viaje_id' => 'required|exists:viajes,id',
            'asiento_id' => 'required|exists:asientos,id',
            'precio' => 'required|numeric|min:0',
            'estado' => 'required|integer|in:0,1',
        ]);

        $pasaje->update($validated);

        return redirect()->route('admin.pasajes.index')->with('success', 'Pasaje actualizado exitosamente.');
    }

    public function destroy(Pasaje $pasaje)
    {
        $pasaje->delete();
        return redirect()->route('admin.pasajes.index')->with('success', 'Pasaje eliminado exitosamente.');
    }
}
