<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora de Cotización</title>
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

        .container { width: 100%; max-width: 650px; }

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

        .tabla-header {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 40px;
            gap: 10px;
            margin-bottom: 10px;
        }

        .tabla-header span {
            font-size: 11px;
            font-weight: 600;
            color: #666;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .producto-fila {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 40px;
            gap: 10px;
            margin-bottom: 12px;
            align-items: center;
        }

        input {
            width: 100%;
            padding: 11px 14px;
            background-color: #111;
            border: 1px solid #2e2e2e;
            border-radius: 8px;
            color: #fff;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s;
        }

        input::placeholder { color: #444; }
        input:focus { border-color: #555; }

        .btn-eliminar {
            background: none;
            border: 1px solid #2e2e2e;
            border-radius: 8px;
            color: #666;
            font-size: 18px;
            cursor: pointer;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: border-color 0.2s, color 0.2s;
        }

        .btn-eliminar:hover { border-color: #ff4444; color: #ff4444; }

        .btn-agregar {
            width: 100%;
            padding: 11px;
            margin-top: 8px;
            background: none;
            border: 1px dashed #333;
            border-radius: 8px;
            color: #666;
            font-size: 14px;
            cursor: pointer;
            transition: border-color 0.2s, color 0.2s;
        }

        .btn-agregar:hover { border-color: #888; color: #aaa; }

        .divider { border: none; border-top: 1px solid #222; margin: 25px 0; }

        .btn-calcular {
            width: 100%;
            padding: 14px;
            background-color: #ffffff;
            color: #111;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: background-color 0.2s, transform 0.1s;
        }

        .btn-calcular:hover { background-color: #e0e0e0; }
        .btn-calcular:active { transform: scale(0.98); }

        .footer { text-align: center; margin-top: 20px; font-size: 12px; color: #444; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="icon">🧾</div>
            <h1>COTIZACIÓN</h1>
            <p>Agrega los productos que necesitas cotizar</p>
        </div>

        <div class="card">
            <form action="/calcular" method="POST">
                @csrf

                <div class="tabla-header">
                    <span>Producto</span>
                    <span>Cantidad</span>
                    <span>Precio Unit.</span>
                    <span></span>
                </div>

                <div id="productos-container">
                    <div class="producto-fila">
                        <input type="text" name="producto[]" placeholder="Ej: Laptop Dell" required>
                        <input type="number" name="cantidad[]" placeholder="1" min="1" required>
                        <input type="number" name="precio_unitario[]" placeholder="0.00" min="0" step="0.01" required>
                        <button type="button" class="btn-eliminar" onclick="eliminarFila(this)">×</button>
                    </div>
                </div>

                <button type="button" class="btn-agregar" onclick="agregarFila()">+ Agregar producto</button>

                <hr class="divider">

                <button type="submit" class="btn-calcular">Calcular Cotización →</button>
            </form>
        </div>

        <div class="footer">IVA incluido al 19%</div>
    </div>

    <script>
        function agregarFila() {
            const container = document.getElementById('productos-container');
            const fila = document.createElement('div');
            fila.classList.add('producto-fila');
            fila.innerHTML = `
                <input type="text" name="producto[]" placeholder="Ej: Monitor LG" required>
                <input type="number" name="cantidad[]" placeholder="1" min="1" required>
                <input type="number" name="precio_unitario[]" placeholder="0.00" min="0" step="0.01" required>
                <button type="button" class="btn-eliminar" onclick="eliminarFila(this)">×</button>
            `;
            container.appendChild(fila);
        }

        function eliminarFila(btn) {
            const filas = document.querySelectorAll('.producto-fila');
            if (filas.length > 1) {
                btn.parentElement.remove();
            }
        }
    </script>
</body>
</html>