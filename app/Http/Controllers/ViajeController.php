<?php

namespace App\Http\Controllers;

use App\Models\Viaje;
use App\Models\Vehiculo;
use App\Models\Ruta;
use App\Models\User;
use Illuminate\Http\Request;
use App\Traits\UserPermissions;
use Inertia\Inertia;

class ViajeController extends Controller
{
    use UserPermissions;

    /**
     * Listado de viajes.
     */
 public function index()
{
    $permissions = $this->getUserPermissions();

    $viajes = Viaje::with([
        'chofer',
        'vehiculo',
        'ruta.origen',   // Cargar origen de la ruta
        'ruta.destino',  // Cargar destino de la ruta
    ])->paginate(10);

    return Inertia::render('GestionarViajes/Viajes/index', [
        'viajes' => $viajes,
        'canViewModuloUsuarios' => $permissions['canViewModuloUsuarios'],
        'canViewModuloVentas' => $permissions['canViewModuloVentas'],
        'canViewModuloReportes' => $permissions['canViewModuloReportes'],
    ]);
}


    /**
     * Formulario de creación de viaje.
     */
   public function create()
{
    $permissions = $this->getUserPermissions();

    // Obtener solo usuarios con rol de chofer
    $choferes = User::whereHas('roles', function ($query) {
        $query->where('name', 'chofer');
    })->get();

    $vehiculos = Vehiculo::all();
    $rutas = Ruta::with(['origen', 'destino'])->get();

    return Inertia::render('GestionarViajes/Viajes/create', [
        'choferes' => $choferes,
        'vehiculos' => $vehiculos,
        'rutas' => $rutas,
        'canViewModuloUsuarios' => $permissions['canViewModuloUsuarios'],
        'canViewModuloVentas' => $permissions['canViewModuloVentas'],
        'canViewModuloReportes' => $permissions['canViewModuloReportes'],
    ]);
}


    /**
     * Guardar un nuevo viaje.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'chofer_id' => 'required|exists:users,id',
            'vehiculo_id' => 'required|exists:vehiculos,id',
            'ruta_id' => 'required|exists:rutas,id',
            'fecha_salida' => 'required|date',
            'hora_salida' => 'required',
        ]);

        Viaje::create($validated);

        return redirect()->route('admin.viajes')->with('success', 'Viaje creado exitosamente.');
    }

    /**
     * Formulario de edición de un viaje.
     */


public function edit(Viaje $viaje)
{
    $permissions = $this->getUserPermissions();

    // Obtener solo usuarios con rol de chofer
    $choferes = User::whereHas('roles', function ($query) {
        $query->where('name', 'chofer');
    })->get();

    $vehiculos = Vehiculo::all();
    $rutas = Ruta::with(['origen', 'destino'])->get();

    return Inertia::render('GestionarViajes/Viajes/edit', [
        'viaje' => $viaje,
        'choferes' => $choferes,
        'vehiculos' => $vehiculos,
        'rutas' => $rutas,
        'canViewModuloUsuarios' => $permissions['canViewModuloUsuarios'],
        'canViewModuloVentas' => $permissions['canViewModuloVentas'],
        'canViewModuloReportes' => $permissions['canViewModuloReportes'],
    ]);
}


    /**
     * Actualizar un viaje existente.
     */
    public function update(Request $request, Viaje $viaje)
    {
        $validated = $request->validate([
            'chofer_id' => 'required|exists:choferes,id',
            'vehiculo_id' => 'required|exists:vehiculos,id',
            'ruta_id' => 'required|exists:rutas,id',
            'fecha_salida' => 'required|date',
            'hora_salida' => 'required',
        ]);

        $viaje->update($validated);

        return redirect()->route('admin.viajes')->with('success', 'Viaje actualizado exitosamente.');
    }

    /**
     * Eliminar un viaje.
     */
    public function destroy(Viaje $viaje)
    {
        $viaje->delete();

        return redirect()->route('admin.viajes')->with('success', 'Viaje eliminado exitosamente.');
    }
}
