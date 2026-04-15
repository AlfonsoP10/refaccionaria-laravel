<!DOCTYPE html>
<html>
<head>
    <title>Cotización</title>
    <style>
        body { font-family: Arial; }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table, th, td {
            border: 1px solid black;
        }

        th, td {
            padding: 8px;
            text-align: center;
        }

        .total {
            margin-top: 20px;
            text-align: right;
            font-size: 18px;
        }
    </style>
</head>
<body>

<div class="header">
    <h2>REFACCIONARIA</h2>
    <h3>Cotización</h3>
</div>

<p>
<strong>Folio:</strong> {{ $cotizacion->id }} <br>
<strong>Cliente:</strong> {{ $cotizacion->cliente->nombre }} <br>
<strong>Fecha:</strong> {{ $cotizacion->created_at }}
</p>

<table>
    <thead>
        <tr>
            <th>Producto</th>
            <th>Cantidad</th>
            <th>Precio</th>
            <th>Subtotal</th>
        </tr>
    </thead>

    <tbody>
        @foreach($cotizacion->detalles as $d)
        <tr>
            <td>{{ $d->producto->nombre }}</td>
            <td>{{ $d->cantidad }}</td>
            <td>${{ $d->precio }}</td>
            <td>${{ $d->subtotal }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="total">
    <strong>Total: ${{ $cotizacion->total }}</strong>
</div>

</body>
</html>
