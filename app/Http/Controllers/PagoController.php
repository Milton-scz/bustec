<?php

namespace App\Http\Controllers;

use App\Models\Pago;
use App\Models\Remate;
use Illuminate\Http\Request;
use App\Traits\UserPermissions;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Exists;
use Inertia\Inertia;
class PagoController extends Controller
{
    use UserPermissions;
    /**
     * Display a listing of the resource.
     */
public function index()
{
    $permissions = $this->getUserPermissions();

    $pagos = Pago::with(['venta.comprador', 'venta.vendedor'])
        ->orderBy('created_at', 'desc')
        ->get();

    return Inertia::render('GestionarVentas/Pagos/index', [
        'pagos' => $pagos,
        'canViewModuloUsuarios' => $permissions['canViewModuloUsuarios'],
        'canViewModuloVentas' => $permissions['canViewModuloVentas'],
        'canViewModuloReportes' => $permissions['canViewModuloReportes'],
    ]);
}



    /**
     * Show the form for creating a new resource.
     */
    public function create(Remate $remate)
    {
       // dd($remate);
        $remate = Remate::find($remate->id);
        $remate->load(['lote', 'productor']); // Cargar relaciones

        //dd($remate);
        $permissions = $this->getUserPermissions();
        return Inertia::render('GestionarVentas/Pagos/create', [
            'remate' => $remate,
             'user' => Auth::user(),
            'canViewModuloUsuarios' => $permissions['canViewModuloUsuarios'],
            'canViewModuloInventario' => $permissions['canViewModuloInventario'],
            'canViewModuloVentas' => $permissions['canViewModuloVentas'],
            'canViewModuloReportes' => $permissions['canViewModuloReportes'],
        ]);
    }



    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Pago $pago)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pago $pago)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pago $pago)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pago $pago)
    {
        //
    }
}
