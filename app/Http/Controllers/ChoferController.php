<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ChoferController extends Controller
{
    public function index()
    {
        $choferes = User::role('chofer')->paginate(10);

        return Inertia::render('GestionarVehiculos/Choferes/index', [
            'choferes' => $choferes,
        ]);
    }

    public function create()
    {
        return Inertia::render('GestionarViajes/Choferes/create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100',
            'cedula' => 'required|string|max:20|unique:users,cedula',
            'celular' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:100|unique:users,email',
        ]);

        $user = User::create($validated);
        $user->assignRole('chofer');

        return redirect()->route('admin.choferes.index')
                         ->with('success', 'Chofer creado exitosamente.');
    }

    public function edit(User $chofer)
    {
        return Inertia::render('GestionarViajes/Choferes/edit', [
            'chofer' => $chofer,
        ]);
    }

    public function update(Request $request, User $chofer)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100',
            'cedula' => 'required|string|max:20|unique:users,cedula,' . $chofer->id,
            'celular' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:100|unique:users,email,' . $chofer->id,
        ]);

        $chofer->update($validated);

        return redirect()->route('admin.choferes.index')
                         ->with('success', 'Chofer actualizado exitosamente.');
    }

    public function destroy(User $chofer)
    {
        $chofer->delete();

        return redirect()->route('admin.choferes.index')
                         ->with('success', 'Chofer eliminado exitosamente.');
    }
}
