<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reporte de Ventas</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 5px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h2>Reporte de Ventas</h2>
    <p>Generado el: {{ now()->format('d/m/Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Fecha</th>
                <th>Vendedor</th>
                <th>Comprador</th>
                <th>Lote N°</th>
                <th>Monto</th>

                <!-- agrega más columnas si es necesario -->
            </tr>
        </thead>
        <tbody>
            @foreach($ventas as $venta)
            <tr>
                <td>{{ $venta->id }}</td>
                <td>{{ $venta->fecha }}</td>
                <td>{{ $venta->comprador->nombre}}</td>
                <td>{{ $venta->vendedor->nombre}}</td>
                <td>{{ optional($venta->detalle_ventas->first())->lote->id ?? 'No disponible' }}</td>
                <td>{{ $venta->montototal}}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
