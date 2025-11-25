<?php

namespace App\Http\Controllers;

use App\Http\Requests\User\UserStoreRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use App\Traits\UserPermissions; // Importar el trait
class UserController extends Controller
{
    use UserPermissions; // Usar el trait en el controlador
    /**
     * Get the permissions for the user.
     *
     * @return array
     */


    public function index()
    {
        // Obtener permisos del usuario
        $permissions = $this->getUserPermissions();

        // Obtener usuarios con roles
        $users = User::with('roles')->paginate(10);

        return Inertia::render('GestionarUsuarios/Usuarios/index', [
            'users' => $users,
            'canViewModuloUsuarios' => $permissions['canViewModuloUsuarios'],
            'canViewModuloVentas' => $permissions['canViewModuloVentas'],
            'canViewModuloReportes' => $permissions['canViewModuloReportes'],
        ]);
    }

    public function create()
    {
        $permissions = $this->getUserPermissions();
        $roles = Role::all();

        return Inertia::render('GestionarUsuarios/Usuarios/create', [
            'roles' => $roles,
            'canViewModuloUsuarios' => $permissions['canViewModuloUsuarios'],

            'canViewModuloVentas' => $permissions['canViewModuloVentas'],
            'canViewModuloReportes' => $permissions['canViewModuloReportes'],
        ]);
    }

    public function store(UserStoreRequest $request)
    {

        // Validar los datos del request
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'cedula' => 'required|string|max:255',
            'celular' => 'required|string|max:255',
            'direccion' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|exists:roles,id',
        ]);
//dd($validated);
        // Encriptar la contraseña
        $validated['password'] = bcrypt($validated['password']);
        $user = User::create($validated);

        // Asignar el rol al usuario
        $user->assignRole($validated['role']);
     //   $user->roles()->attach($validated['role']);

        // Redirigir después de la creación del usuario
        return redirect()->route('admin.users')->with('success', 'Usuario creado exitosamente.');
    }

    public function edit(User $user)
    {
        $permissions = $this->getUserPermissions();
        $roles = Role::all();
        return Inertia::render('GestionarUsuarios/Usuarios/edit', [
            'user' => $user,
            'roles' => $roles,
            'canViewModuloUsuarios' => $permissions['canViewModuloUsuarios'],

            'canViewModuloVentas' => $permissions['canViewModuloVentas'],
            'canViewModuloReportes' => $permissions['canViewModuloReportes'],
        ]);
    }

    public function update(Request $request, User $user)
    {
        // Validar los datos del request
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'cedula' => 'required|string|max:255',
            'celular' => 'required|string|max:255',
            'direccion' => 'required|string|max:255',
            'email' => 'required',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|exists:roles,id',
        ]);

        // Encriptar la contraseña si es proporcionada
        if (!empty($validatedData['password'])) {
            $validatedData['password'] = bcrypt($validatedData['password']);
        } else {
            unset($validatedData['password']); // Eliminar campo de contraseña si no es actualizado
        }

        // Actualizar el usuario
        $user->update($validatedData);

        // Actualizar el rol del usuario
        $user->roles()->sync([$validatedData['role']]);

        // Redirigir con éxito
        return redirect()->route('admin.users')->with('success', 'Usuario y rol actualizados exitosamente.');
    }

    public function destroy(User $user)
    {
        // Eliminar usuario
        $user->delete();

        // Redirigir después de eliminar
        return redirect()->route('admin.users');
    }
}
