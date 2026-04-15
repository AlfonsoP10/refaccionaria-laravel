<!DOCTYPE html>
<html>
<head>
    <title>Venta PDF</title>
    <style>
        body { font-family: Arial; }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .info {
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
            text-align: right;
            margin-top: 20px;
            font-size: 18px;
        }
    </style>
</head>
<body>

<div class="header">
    <h2>REFACCIONARIA</h2>
    <p>Ticket de Venta</p>
</div>

<div class="info">
    <strong>Folio:</strong> {{ $venta->id }} <br>
    <strong>Fecha:</strong> {{ $venta->created_at }}
</div>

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
        @foreach($venta->detalles as $d)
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
    <strong>Total: ${{ $venta->total }}</strong>
</div>

</body>
</html>
