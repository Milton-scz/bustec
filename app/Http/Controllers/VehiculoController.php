<?php

namespace App\Http\Controllers;

use App\Models\Vehiculo;
use Illuminate\Http\Request;
use App\Traits\UserPermissions;
use Inertia\Inertia;

class VehiculoController extends Controller
{
    use UserPermissions;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $permissions = $this->getUserPermissions();
        $vehiculos = Vehiculo::paginate(10);

        return Inertia::render('GestionarVehiculos/Vehiculos/index', [
            'vehiculos' => $vehiculos,
            'canViewModuloUsuarios' => $permissions['canViewModuloUsuarios'],

            'canViewModuloVentas' => $permissions['canViewModuloVentas'],
            'canViewModuloReportes' => $permissions['canViewModuloReportes'],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $permissions = $this->getUserPermissions();

        return Inertia::render('GestionarVehiculos/Vehiculos/create', [
            'canViewModuloUsuarios' => $permissions['canViewModuloUsuarios'],

            'canViewModuloVentas' => $permissions['canViewModuloVentas'],
            'canViewModuloReportes' => $permissions['canViewModuloReportes'],
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
{
    $request->validate([
        'placa' => 'required|string|max:20|unique:vehiculos,placa',
        'capacidad' => 'required|integer|min:1',
        'estado' => 'required|integer|in:0,1', // 0=desactivado, 1=activo
        'foto' => 'nullable|image|max:2048',   // Validación de imagen
    ]);

    $data = $request->only(['placa', 'capacidad', 'estado']);

    // Subida de imagen si existe
    if ($request->hasFile('foto')) {
        $image = $request->file('foto');
        $destinationPath = 'imagenes/vehiculos/';
        $filename = time() . '-' . $image->getClientOriginalName();
        $image->move(public_path($destinationPath), $filename);
        $data['foto'] = url($destinationPath . $filename); // Guardar URL completa
    }

    Vehiculo::create($data);

    return redirect()->route('admin.vehiculos')->with('success', 'Vehículo creado exitosamente.');
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Vehiculo $vehiculo)
    {
        $permissions = $this->getUserPermissions();

        return Inertia::render('GestionarVehiculos/Vehiculos/edit', [
            'vehiculo' => $vehiculo,
            'canViewModuloUsuarios' => $permissions['canViewModuloUsuarios'],

            'canViewModuloVentas' => $permissions['canViewModuloVentas'],
            'canViewModuloReportes' => $permissions['canViewModuloReportes'],
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Vehiculo $vehiculo)
    {
        $request->validate([
            'placa' => 'required|string|max:20|unique:vehiculos,placa,' . $vehiculo->id,
            'capacidad' => 'required|integer|min:1',
            'estado' => 'required|integer|in:0,1',
        ]);

        $vehiculo->update($request->only(['placa', 'capacidad', 'estado']));

        return redirect()->route('admin.vehiculos')->with('success', 'Vehículo actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vehiculo $vehiculo)
    {
        $vehiculo->delete();

        return redirect()->route('admin.vehiculos')->with('success', 'Vehículo eliminado exitosamente.');
    }
}
