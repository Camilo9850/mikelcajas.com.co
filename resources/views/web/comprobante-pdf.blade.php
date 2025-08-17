
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comprobante de Pago - Milek</title>
    <style>
        body {
            font-family: 'Montserrat', Arial, sans-serif;
            background: #f4f6f8;
            color: #222;
            margin: 0;
            padding: 0;
        }
        .comprobante-container {
            max-width: 700px;
            margin: 40px auto;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08);
            padding: 32px 40px;
        }
        .header {
            display: flex;
            align-items: center;
            border-bottom: 2px solid #28a745;
            padding-bottom: 18px;
            margin-bottom: 24px;
        }
        .header img {
            height: 60px;
            margin-right: 24px;
        }
        .header-title {
            font-size: 2rem;
            font-weight: 700;
            color: #28a745;
            letter-spacing: 1px;
        }
        .info {
            margin-bottom: 18px;
            font-size: 1.1rem;
        }
        .info strong {
            color: #28a745;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }
        .table th, .table td {
            border: 1px solid #e0e0e0;
            padding: 10px 8px;
            text-align: left;
        }
        .table th {
            background: #e9f7ef;
            color: #28a745;
            font-weight: 600;
        }
        .table tfoot th {
            background: #f8f9fa;
            text-align: right;
            font-size: 1.1rem;
        }
        .total {
            color: #28a745;
            font-size: 1.2rem;
            font-weight: bold;
        }
        .footer {
            text-align: right;
            font-size: 1rem;
            color: #888;
            margin-top: 24px;
        }
    </style>
</head>
<body>
    <div class="comprobante-container">
        <div class="header">
            <img src="{{ public_path('img/milek.png') }}" alt="Logo Milek">
            <span class="header-title">Comprobante de Pago</span>
        </div>
        <div class="info">
            <strong>Número de Pedido:</strong> {{ $comprobante['numero_pedido'] ?? '' }}<br>
            <strong>Cliente:</strong> {{ $comprobante['cliente']['nombre'] ?? '' }} {{ $comprobante['cliente']['apellido'] ?? '' }}<br>
            <strong>Email:</strong> {{ $comprobante['cliente']['correo'] ?? '' }}<br>
            <strong>Fecha:</strong> {{ $comprobante['fecha'] ?? date('d/m/Y') }}<br>
            <strong>Método de pago:</strong> PSE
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
                @foreach($comprobante['productos'] as $prod)
                <tr>
                    <td>{{ $prod['nombre'] }}</td>
                    <td>{{ $prod['cantidad'] }}</td>
                    <td>${{ number_format($prod['precio'], 0, ',', '.') }}</td>
                    <td>${{ number_format($prod['subtotal'], 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3" class="text-end">Total</th>
                    <th class="total">${{ number_format($comprobante['total'], 0, ',', '.') }}</th>
                </tr>
            </tfoot>
        </table>
        <div class="footer">
            Milek S.A.S. | www.milek.com.co
        </div>
    </div>
</body>
</html>
