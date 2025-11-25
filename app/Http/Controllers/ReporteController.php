<?php

namespace App\Http\Controllers;

use App\Models\Lote;
use App\Models\Producto;
use App\Models\Reporte;
use App\Models\Venta;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Barryvdh\DomPDF\Facade\Pdf;

class ReporteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
 public function index()
{
// Ventas por mes (año actual)
$ventasPorMes = Venta::selectRaw("MONTH(fecha) as mes, SUM(montototal) as monto_total")
    ->whereYear('fecha', Carbon::now()->year)
    ->groupBy('mes')->orderBy('mes')->get();

// Ventas por día (solo de esta semana)
$ventasPorDia = Venta::selectRaw("DAYNAME(fecha) as dia, SUM(montototal) as monto_total")
    ->whereBetween('fecha', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
    ->groupBy('dia')->get();

// Ventas por año (últimos 10 años)
$ventasPorAno = Venta::selectRaw("YEAR(fecha) as anio, SUM(montototal) as monto_total")
    ->whereYear('fecha', '>=', Carbon::now()->year - 9)
    ->groupBy('anio')->orderBy('anio')->get();

return Inertia::render('GestionarReportesEstadisticas/Reportes/index', [
    'ventasPorMes' => $ventasPorMes,
    'ventasPorDia' => $ventasPorDia,
    'ventasPorAno' => $ventasPorAno,
]);

}


public function ventasPorRango(Request $request)
{
    $inicio = $request->input('inicio');
    $fin = $request->input('fin');

    $ventasPorRango = Venta::selectRaw("DATE(fecha) as fecha, SUM(montototal) as monto_total")
        ->whereBetween('fecha', [$inicio, $fin])
        ->groupByRaw('DATE(fecha)')
        ->orderBy('fecha')
        ->get();

    return Inertia::render('GestionarReportesEstadisticas/Reportes/index', [
        'ventasPorMes' => $ventasPorRango,
        'ventasPorDia' => [],  // si los necesitas
        'ventasPorAno' => [],  // si los necesitas
        'ventasPorRango' => $ventasPorRango,
    ]);
}



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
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
public function generarPDF(Request $request)
{
    $tipo = $request->input('tipo');
    $ventas = collect();

    if ($tipo === 'mes') {
        $ventas = Venta::with([
        'vendedor',
        'comprador',
        'detalle_ventas.lote', // Agregamos 'lote' dentro de los detalles
        'pago'
    ])
            ->whereYear('fecha', now()->year)
            ->orderBy('fecha')
            ->get();
    } elseif ($tipo === 'dia') {
        $ventas = Venta::with('detalle_ventas.lote')
            ->whereBetween('fecha', [
                now()->startOfWeek(), now()->endOfWeek()
            ])
            ->orderBy('fecha')
            ->get();
    } elseif ($tipo === 'año') {
        $ventas = Venta::with('detalle_ventas.lote')
            ->whereYear('fecha', now()->year)
            ->orderBy('fecha')
            ->get();
    } elseif ($tipo === 'rango') {
        $inicio = $request->input('inicio');
        $fin = $request->input('fin');

        $ventas = Venta::with('detalle_ventas.lote')
            ->whereBetween('fecha', [$inicio, $fin])
            ->orderBy('fecha')
            ->get();
    }

    $pdf = Pdf::loadView('reportes_ventas', compact('ventas'));

    return $pdf->download('reporte_ventas.pdf');
}


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Reporte $reporte)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Reporte $reporte)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Reporte $reporte)
    {
        //
    }
}
