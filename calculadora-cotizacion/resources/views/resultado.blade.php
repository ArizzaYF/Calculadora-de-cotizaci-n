<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado de Cotización</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
            background-color: #111111;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .container { width: 100%; max-width: 750px; }

        .header { text-align: center; margin-bottom: 35px; }
        .header .icon { font-size: 36px; margin-bottom: 10px; }
        .header h1 { font-size: 24px; font-weight: 700; color: #fff; letter-spacing: 1px; }
        .header p { font-size: 13px; color: #888; margin-top: 6px; }

        .card {
            background-color: #1a1a1a;
            border: 1px solid #2a2a2a;
            border-radius: 16px;
            padding: 35px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead th {
            font-size: 11px;
            font-weight: 600;
            color: #666;
            letter-spacing: 1px;
            text-transform: uppercase;
            padding: 0 0 15px 0;
            text-align: left;
            border-bottom: 1px solid #222;
        }

        thead th:not(:first-child) { text-align: right; }

        tbody td {
            padding: 14px 0;
            font-size: 14px;
            color: #ddd;
            border-bottom: 1px solid #1e1e1e;
            vertical-align: middle;
        }

        tbody td:not(:first-child) { text-align: right; }

        .producto-nombre {
            font-weight: 600;
            color: #fff;
        }

        .producto-cantidad {
            color: #888;
            font-size: 12px;
            margin-top: 3px;
        }

        .divider { border: none; border-top: 1px solid #2e2e2e; margin: 25px 0; }

        .totales {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 10px;
        }

        .total-fila {
            display: flex;
            justify-content: space-between;
            width: 260px;
            font-size: 13px;
            color: #888;
        }

        .total-fila span:last-child { color: #ccc; font-weight: 600; }

        .total-general {
            display: flex;
            justify-content: space-between;
            width: 260px;
            padding-top: 12px;
            border-top: 1px solid #2e2e2e;
            font-size: 18px;
            font-weight: 700;
            color: #fff;
        }

        .btn-volver {
            display: block;
            text-align: center;
            margin-top: 30px;
            padding: 14px;
            background-color: #ffffff;
            color: #111;
            text-decoration: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.5px;
            transition: background-color 0.2s, transform 0.1s;
        }

        .btn-volver:hover { background-color: #e0e0e0; }
        .btn-volver:active { transform: scale(0.98); }

        .footer { text-align: center; margin-top: 20px; font-size: 12px; color: #444; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="icon">✅</div>
            <h1>COTIZACIÓN</h1>
            <p>Resumen detallado de tu cotización</p>
        </div>

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Precio Unit.</th>
                        <th>Subtotal</th>
                        <th>IVA 19%</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                    <tr>
                        <td>
                            <div class="producto-nombre">{{ $item['producto'] }}</div>
                            <div class="producto-cantidad">{{ $item['cantidad'] }} unidades</div>
                        </td>
                        <td>${{ number_format($item['precio_unitario'], 2) }}</td>
                        <td>${{ number_format($item['subtotal'], 2) }}</td>
                        <td>${{ number_format($item['iva'], 2) }}</td>
                        <td>${{ number_format($item['total'], 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <hr class="divider">

            <div class="totales">
                <div class="total-fila">
                    <span>Subtotal general</span>
                    <span>${{ number_format($gran_subtotal, 2) }}</span>
                </div>
                <div class="total-fila">
                    <span>IVA total (19%)</span>
                    <span>${{ number_format($gran_iva, 2) }}</span>
                </div>
                <div class="total-general">
                    <span>Total</span>
                    <span>${{ number_format($gran_total, 2) }}</span>
                </div>
            </div>

            <a href="/" class="btn-volver">← Nueva Cotización</a>
        </div>

        <div class="footer">Calculadora de Cotización — IVA 19%</div>
    </div>
</body>
</html>