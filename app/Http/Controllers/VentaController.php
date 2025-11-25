<?php

namespace App\Http\Controllers;

use App\Models\DetalleVenta;
use App\Models\Pago;
use App\Models\Pasaje;
use App\Models\Producto;
use App\Models\User;
use App\Models\Venta;
use App\Models\Viaje;
use Barryvdh\DomPDF\Facade\Pdf; // Asegúrate de importar el Facade
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Inertia\Inertia;

class VentaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index()
{
    $ventas = Venta::with([
        'vendedor',
        'comprador',
        'pagos' // Trae todos los pagos de cada venta
    ])
    ->orderBy('created_at', 'desc')
    ->get();

  $pagos = Pago::with('venta.comprador')->get();

    return Inertia::render('GestionarVentas/Ventas/index', [
        'ventas' => $ventas,
        'pagos' => $pagos,
    ]);
}

public function pagosPendientes(Request $request)
{
    dd($request->all());
    $request->validate([
        'comprador_id' => 'required|exists:users,id'
    ]);

    $compradorId = $request->input('comprador_id');

    try {
        $pagos = Pago::with('venta')
            ->where('estado', 0) // 0 = pendiente
            ->whereHas('venta', fn($q) => $q->where('comprador_id', $compradorId))
            ->get();

        return response()->json(['pagos' => $pagos]);
    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Error al obtener pagos pendientes',
            'message' => $e->getMessage()
        ], 500);
    }
}




    /**
     * Show the form for creating a new resource.
     */

public function create()
{
    // Obtener viajes con sus relaciones
    $viajes = Viaje::with([
        'ruta.origen',
        'ruta.destino',
        'vehiculo',
    ])->get();

    // Traer solo pasajes disponibles (estado = 0) y agrupar por viaje_id
    $pasajes = Pasaje::with('asiento')
        ->where('estado', 0)
        ->get()
        ->groupBy('viaje_id');

    // Clientes con rol 'cliente'
    $clientes = User::role('cliente')->get();

    return Inertia::render('GestionarVentas/Ventas/create', [
        'clientes' => $clientes,
        'viajes' => $viajes,
        'pasajes' => $pasajes,
    ]);
}






    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
{
    $data = $request->validate([
        'comprador_id' => 'required|exists:users,id',
        'viaje_id' => 'required|exists:viajes,id',
        'pasaje_ids' => 'required|array|min:1',
        'pasaje_ids.*' => 'exists:pasajes,id',
        'tipo_pago' => 'required|in:contado,credito',
        'montototal' => 'required|numeric|min:0',
    ]);

    // Convertir tipo de pago a número
    $tipoVenta = $data['tipo_pago'] === 'contado' ? 1 : 2;

    // Crear la venta
    $venta = Venta::create([
        'comprador_id' => $data['comprador_id'],
        'vendedor_id' => auth()->id(),
        'tipo' => $tipoVenta, // 🔹 ahora es entero
        'montototal' => $data['montototal'],
        'estado' => 0, // 1=pagado si contado
    ]);

    // Relacionar los pasajes con la venta
    foreach ($data['pasaje_ids'] as $pid) {
        Pasaje::where('id', $pid)->update([
            'venta_id' => $venta->id,
            'estado' => 1, // 0=disponible, 1=reservado 2=vendido
        ]);
    }

    // Crear pagos según tipo de venta
    if ($data['tipo_pago'] === 'contado') {
        Pago::create([
            'venta_id' => $venta->id,
            'fechapago' => now(),
            'estado' => 0,
            'metodopago' => 0,
            'monto' => $venta->montototal,
        ]);
    } else {
        $montoMitad = $venta->montototal / 2;

        Pago::create([
            'venta_id' => $venta->id,
            'fechapago' => now(),
            'estado' => 0,
            'metodopago' => 0,
            'monto' => $montoMitad,
        ]);

        Pago::create([
            'venta_id' => $venta->id,
            'fechapago' => now(),
            'estado' => 0,
            'metodopago' => 0,
            'monto' => $montoMitad,
        ]);
    }

    return redirect()->route('admin.ventas')
        ->with('success', 'Venta creada correctamente.');
}

public function recibo(Venta $venta)
{
    // Cargar pasajes con viaje y ruta, incluyendo origen y destino
    $pasajes = $venta->pasajes()->with([
        'viaje.ruta.origen',
        'viaje.ruta.destino'
    ])->get();

    // Cargar pagos
    $pagos = $venta->pagos;

    $pdf = Pdf::loadView('recibos.venta', compact('venta', 'pasajes', 'pagos'));
    return $pdf->stream("Recibo_Venta_{$venta->id}.pdf");
}



    /**
     * Display the specified resource.
     */
    public function show(Venta $venta)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Venta $venta)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Venta $venta)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Venta $venta)
    {
        $venta->delete();
        return redirect()->route('admin.ventas');
    }
}
