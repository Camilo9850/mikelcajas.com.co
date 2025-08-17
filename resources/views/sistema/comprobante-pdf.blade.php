    <!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comprobante de Pago</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 14px; }
        .header { background: #28a745; color: #fff; padding: 10px; }
        .table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .table th, .table td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        .table th { background: #f8f9fa; }
        .total { text-align: right; font-weight: bold; }
        .info { margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Comprobante de Pago</h2>
    </div>
    <div class="info">
        <strong>Número de Pedido:</strong> {{ $pedido->numero_pedido ?? '' }}<br>
        <strong>Cliente:</strong> {{ $cli->nombre ?? '' }} {{ $cli->apellido ?? '' }}<br>
        <strong>Email:</strong> {{ $cli->correo ?? '' }}<br>
        <strong>Fecha:</strong> {{ date('d/m/Y', strtotime($pedido->fecha_pedido)) }}<br>
        <strong>Método de pago:</strong> {{ $pedido->pago ?? '' }}
    </div>
    <table class="table">
        <thead>
            <tr>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Precio Unitario</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($aPedidoProductos as $prod)
            <tr>
                <td>{{ $prod->nombre ?? '' }}</td>
                <td>{{ $prod->cantidad }}</td>
                <td>${{ number_format($prod->precio_unitario ?? $prod->precio, 0, ',', '.') }}</td>
                <td>${{ number_format($prod->subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="total">Total</td>
                <td>${{ number_format($pedido->total, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
