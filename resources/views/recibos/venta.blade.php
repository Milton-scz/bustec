<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recibo de Venta #{{ $venta->id }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 14px; margin: 0; padding: 0; }
        .container { padding: 20px; }
        h1, h2 { margin: 0; padding: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background-color: #f2f2f2; }
        .text-right { text-align: right; }
        .totales { margin-top: 20px; width: 100%; }
        .totales td { border: none; }
        .footer { margin-top: 40px; text-align: center; font-size: 12px; }
    </style>
</head>
<body>

<div class="container">
    <h1>Recibo de Venta #{{ $venta->id }}</h1>
    <h2>Fecha: {{ $venta->created_at->format('d/m/Y') }}</h2>

    <hr>

    <h3>Datos del Comprador</h3>
    <p>
        Nombre: {{ $venta->comprador->name ?? 'N/A' }}<br>
        Cédula / NIT: {{ $venta->comprador->cedula ?? 'N/A' }}<br>
        Teléfono: {{ $venta->comprador->celular ?? 'N/A' }}<br>
        Correo: {{ $venta->comprador->email ?? 'N/A' }}
    </p>

    <h3>Datos del Vendedor</h3>
    <p>
        Nombre: {{ $venta->vendedor->name ?? 'N/A' }}
    </p>

    <h3>Pasajes</h3>
    <table>
        <thead>
        <tr>
            <th>#</th>
            <th>Origen</th>
            <th>Destino</th>
            <th>Fecha</th>
            <th>Hora</th>
            <th>Monto (Bs)</th>
        </tr>
        </thead>
        <tbody>
        @foreach($pasajes as $index => $pasaje)
               <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $pasaje->viaje->ruta->origen->nombre ?? 'N/A' }}</td>
                <td>{{ $pasaje->viaje->ruta->destino->nombre ?? 'N/A' }}</td>
                <td>{{ \Carbon\Carbon::parse($pasaje->viaje->fecha_salida)->format('d/m/Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($pasaje->viaje->hora_salida)->format('H:i') }}</td>
                <td class="text-right">{{ number_format($pasaje->precio, 2) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <h3>Pagos</h3>
    <table>
        <thead>
        <tr>
            <th>#</th>
            <th>Tipo de Pago</th>
            <th>Monto (Bs)</th>
            <th>Estado</th>
        </tr>
        </thead>
        <tbody>
        @foreach($pagos as $index => $pago)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $pago->metodopago ?? 'N/A' }}</td>
                <td class="text-right">{{ number_format($pago->monto, 2) }}</td>
                <td>{{ $pago->estado == 2 ? 'Pagado' : 'Pendiente' }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <table class="totales">
        <tr>
            <td class="text-right"><strong>Total Venta:</strong></td>
            <td class="text-right"><strong>{{ number_format($venta->montototal, 2) }} Bs</strong></td>
        </tr>
    </table>

    <div class="footer">
        Recibo generado automáticamente por el sistema.<br>
        Venta ID: {{ $venta->id }}
    </div>
</div>
</body>
</html>
