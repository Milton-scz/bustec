<?php

namespace App\Http\Controllers;

use App\Models\Destino;
use Illuminate\Http\Request;
use App\Traits\UserPermissions;
use Inertia\Inertia;

class DestinoController extends Controller
{
    use UserPermissions;

    /**
     * Mostrar listado de destinos.
     */
    public function index()
    {
        $permissions = $this->getUserPermissions();
        $destinos = Destino::paginate(10);

        return Inertia::render('GestionarViajes/Destinos/index', [
            'destinos' => $destinos,
            'canViewModuloUsuarios' => $permissions['canViewModuloUsuarios'],
            'canViewModuloVentas' => $permissions['canViewModuloVentas'],
            'canViewModuloReportes' => $permissions['canViewModuloReportes'],
        ]);
    }

    /**
     * Mostrar formulario de creación de destino.
     */
    public function create()
    {
        $permissions = $this->getUserPermissions();

        return Inertia::render('GestionarViajes/Destinos/create', [
            'canViewModuloUsuarios' => $permissions['canViewModuloUsuarios'],
            'canViewModuloVentas' => $permissions['canViewModuloVentas'],
            'canViewModuloReportes' => $permissions['canViewModuloReportes'],
        ]);
    }

    /**
     * Guardar un nuevo destino en la base de datos.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100|unique:destinos,nombre',
            'descripcion' => 'nullable|string|max:255',
        ]);

        Destino::create($validated);

        return redirect()->route('admin.destinos')->with('success', 'Destino creado exitosamente.');
    }

    /**
     * Mostrar el formulario para editar un destino.
     */
    public function edit(Destino $destino)
    {
        $permissions = $this->getUserPermissions();

        return Inertia::render('GestionarViajes/Destinos/edit', [
            'destino' => $destino,
            'canViewModuloUsuarios' => $permissions['canViewModuloUsuarios'],
            'canViewModuloVentas' => $permissions['canViewModuloVentas'],
            'canViewModuloReportes' => $permissions['canViewModuloReportes'],
        ]);
    }

    /**
     * Actualizar un destino existente.
     */
    public function update(Request $request, Destino $destino)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100|unique:destinos,nombre,' . $destino->id,
            'descripcion' => 'nullable|string|max:255',
        ]);

        $destino->update($validated);

        return redirect()->route('admin.destinos')->with('success', 'Destino actualizado exitosamente.');
    }

    /**
     * Eliminar un destino.
     */
    public function destroy(Destino $destino)
    {
        $destino->delete();

        return redirect()->route('admin.destinos')->with('success', 'Destino eliminado exitosamente.');
    }
}
