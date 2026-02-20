<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora de Cotización</title>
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
            letter-spacing: 0.5px;
        }

        .card {
            background-color: #1a1a1a;
            border: 1px solid #2a2a2a;
            border-radius: 16px;
            padding: 35px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #aaa;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 13px 16px;
            background-color: #111;
            border: 1px solid #2e2e2e;
            border-radius: 8px;
            color: #fff;
            font-size: 15px;
            transition: border-color 0.2s;
            outline: none;
        }

        input::placeholder {
            color: #444;
        }

        input:focus {
            border-color: #555;
        }

        button {
            width: 100%;
            padding: 14px;
            margin-top: 8px;
            background-color: #ffffff;
            color: #111111;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: background-color 0.2s, transform 0.1s;
        }

        button:hover {
            background-color: #e0e0e0;
        }

        button:active {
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
            <div class="icon">🧾</div>
            <h1>COTIZACIÓN</h1>
            <p>Ingresa los datos del producto para calcular</p>
        </div>

        <div class="card">
            <form action="/calcular" method="POST">
                @csrf

                <div class="form-group">
                    <label>Producto</label>
                    <input type="text" name="producto" placeholder="Ej: Laptop Dell XPS" required>
                </div>

                <div class="form-group">
                    <label>Cantidad</label>
                    <input type="number" name="cantidad" placeholder="Ej: 3" min="1" required>
                </div>

                <div class="form-group">
                    <label>Precio Unitario</label>
                    <input type="number" name="precio_unitario" placeholder="Ej: 1500000" min="0" step="0.01" required>
                </div>

                <button type="submit">Calcular Cotización →</button>
            </form>
        </div>

        <div class="footer">IVA incluido al 19%</div>
    </div>
</body>
</html>