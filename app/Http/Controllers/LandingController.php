<?php

namespace App\Http\Controllers;

use App\Models\Destino;
use App\Models\Viaje;
use App\Models\Pasaje;
use App\Models\User;
use App\Models\PageViews;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;

class LandingController extends Controller
{
    // Página principal (Landing)
    public function __invoke()
    {
        $pageName = 'Página principal';
        $PageView = $this->pageViews($pageName);

        // Traer últimos viajes disponibles (estado 0 = disponible)
      $viajes = Viaje::with('ruta.origen', 'ruta.destino','vehiculo')->get();
      $destinos = Destino::all();


        return Inertia::render('Welcome', [
            'viajes' => $viajes,
            'destinos' => $destinos,
            'pageView' => $PageView
        ]);
    }

    // Mostrar formulario de registro de usuario
    public function registerUser()
    {
        return Inertia::render('LandingPage/UserRegister');
    }

    // Guardar nuevo usuario
    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'celular'  => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $user = User::create($validated);

        // Rol por defecto = cliente
        $user->assignRole('customer');
        Auth::login($user);

        return redirect()->route('landing');
    }


    // Mostrar todos los viajes disponibles
    public function showAllViajes()
    {
        $pageName = 'Viajes disponibles';
        $PageView = $this->pageViews($pageName);

        $viajes = Viaje::with(['ruta', 'bus'])
            ->where('estado', 0)
            ->orderBy('created_at', 'desc')
            ->get();

        return Inertia::render('LandingPage/SeccionViajes', [
            'viajes' => $viajes,
            'pageView' => $PageView
        ]);
    }


    // Buscador de viajes (por origen, destino, fecha)
   public function search(Request $request)
    {
        $query = Viaje::query();

        if ($request->filled('origen')) {
            $query->whereHas('ruta.origen', function ($q) use ($request) {
                $q->where('id', $request->origen);
            });
        }

        if ($request->filled('destino')) {
            $query->whereHas('ruta.destino', function ($q) use ($request) {
                $q->where('id', $request->destino);
            });
        }

        if ($request->filled('fechaIda')) {
            $query->whereDate('fecha_salida', '>=', $request->fechaIda);
        }

        if ($request->filled('fechaVuelta')) {
            $query->whereDate('fecha_salida', '<=', $request->fechaVuelta);
        }

        // Cargar relaciones necesarias para la vista
        $viajes = $query->with(['ruta.origen', 'ruta.destino', 'vehiculo'])->get();

        return response()->json(['viajes' => $viajes]);
    }


    // Contador de visitas
    public function pageViews($pageName)
    {
        $PageView = PageViews::where('page_name', $pageName)->first();

        if (!$PageView) {
            $PageView = PageViews::create([
                'page_name' => $pageName,
                'visits' => 1,
            ]);
        } else {
            $PageView->increment('visits');
        }

        return $PageView;
    }
}
