<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission; // Importamos el modelo Permission
use App\Models\User;



class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'web']);
        // Verificar si el rol "gerente" existe
        $role = Role::firstOrCreate(
            ['name' => 'gerente', 'guard_name' => 'web']

        );
 Role::firstOrCreate(['name' => 'chofer', 'guard_name' => 'web']);

        $permissions = [
            'ver-dashboard',
            'ver-modulo-usuarios',
            'crear-usuarios',
            'editar-usuarios',
            'eliminar-usuarios',
            'ver-reportes',
            'administrar-permisos',
            'ver-modulo-ventas',
            'ver-modulo-buses',
            'ver-modulo-reportes',
        ];

        foreach ($permissions as $permissionName) {
            Permission::firstOrCreate(['name' => $permissionName]);
            $role->givePermissionTo($permissionName);
        }
        // Asignar el permiso al rol "gerente"


        // Verificar si el usuario "alison@gmail.com" ya existe
        $user = User::where('email', 'joshua@gmail.com')->first();

        if (!$user) {
            // Crear el usuario
            $user = User::create([
                'name' => 'ramiro',
                'cedula' => '9877532',
                'celular' => '59176888888',
                'direccion' => 'Zona Norte',
                'email' => 'ramiro@gmail.com',
                'password' => Hash::make('admin'),
            ]);

            // Asignar el rol "gerente" al usuario
            $user->assignRole($role);
        }


    }
}
