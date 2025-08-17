<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Resumen de compra - PDF</title>
    <style>
        body { font-family: Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f4f6f9; }
    </style>
</head>
<body>
    <h2>Resumen de compra</h2>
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
            @foreach($aCarritos as $carrito)
            <tr>
                <td>{{ $carrito->nombre }}</td>
                <td>{{ $carrito->cantidad }}</td>
                <td>${{ number_format($carrito->precio, 0, ',', '.') }}</td>
                <td>${{ number_format($carrito->subtotal ?? ($carrito->precio * $carrito->cantidad), 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <p style="margin-top:20px;"><strong>Total:</strong> ${{ number_format(collect($aCarritos)->sum('subtotal'), 0, ',', '.') }}</p>
</body>
</html>
