<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado de Cotización</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
            background-color: #111111;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            width: 100%;
            max-width: 480px;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 35px;
        }

        .header .icon {
            font-size: 36px;
            margin-bottom: 10px;
        }

        .header h1 {
            font-size: 24px;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: 1px;
        }

        .header p {
            font-size: 13px;
            color: #888;
            margin-top: 6px;
        }

        .card {
            background-color: #1a1a1a;
            border: 1px solid #2a2a2a;
            border-radius: 16px;
            padding: 35px;
        }

        .badge {
            display: inline-block;
            background-color: #222;
            border: 1px solid #333;
            color: #aaa;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            padding: 5px 12px;
            border-radius: 20px;
            margin-bottom: 25px;
        }

        .fila {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 13px 0;
            border-bottom: 1px solid #222;
            font-size: 14px;
        }

        .fila span:first-child {
            color: #777;
            font-weight: 500;
        }

        .fila span:last-child {
            color: #ddd;
            font-weight: 600;
        }

        .divider {
            border: none;
            border-top: 1px solid #2e2e2e;
            margin: 20px 0;
        }

        .total-fila {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 5px 0;
        }

        .total-fila span:first-child {
            font-size: 14px;
            font-weight: 700;
            color: #fff;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .total-fila span:last-child {
            font-size: 26px;
            font-weight: 700;
            color: #ffffff;
        }

        .btn-volver {
            display: block;
            text-align: center;
            margin-top: 25px;
            padding: 14px;
            background-color: #ffffff;
            color: #111111;
            text-decoration: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.5px;
            transition: background-color 0.2s, transform 0.1s;
        }

        .btn-volver:hover {
            background-color: #e0e0e0;
        }

        .btn-volver:active {
            transform: scale(0.98);
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            color: #444;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="icon">✅</div>
            <h1>COTIZACIÓN</h1>
            <p>Resumen de tu cotización</p>
        </div>

        <div class="card">
            <div class="badge">{{ $producto }}</div>

            <div class="fila">
                <span>Cantidad</span>
                <span>{{ $cantidad }} unidades</span>
            </div>
            <div class="fila">
                <span>Precio Unitario</span>
                <span>${{ number_format($precio_unitario, 2) }}</span>
            </div>
            <div class="fila">
                <span>Subtotal</span>
                <span>${{ number_format($subtotal, 2) }}</span>
            </div>
            <div class="fila">
                <span>IVA (19%)</span>
                <span>${{ number_format($iva, 2) }}</span>
            </div>

            <hr class="divider">

            <div class="total-fila">
                <span>Total</span>
                <span>${{ number_format($total, 2) }}</span>
            </div>

            <a href="/" class="btn-volver">← Nueva Cotización</a>
        </div>

        <div class="footer">Calculadora de Cotización — IVA 19%</div>
    </div>
</body>
</html>