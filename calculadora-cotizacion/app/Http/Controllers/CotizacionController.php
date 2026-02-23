<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CotizacionController extends Controller
{
    public function index()
    {
        return view('formulario');
    }

    public function calcular(Request $request)
    {
        $productos = $request->input('producto');
        $cantidades = $request->input('cantidad');
        $precios = $request->input('precio_unitario');

        $iva_porcentaje = 0.19;

        $items = [];
        $gran_subtotal = 0;
        $gran_iva = 0;
        $gran_total = 0;

        foreach ($productos as $i => $producto) {
            $cantidad = $cantidades[$i];
            $precio_unitario = $precios[$i];

            $subtotal = $cantidad * $precio_unitario;
            $iva = $subtotal * $iva_porcentaje;
            $total = $subtotal + $iva;

            $items[] = [
                'producto'       => $producto,
                'cantidad'       => $cantidad,
                'precio_unitario'=> $precio_unitario,
                'subtotal'       => $subtotal,
                'iva'            => $iva,
                'total'          => $total,
            ];

            $gran_subtotal += $subtotal;
            $gran_iva      += $iva;
            $gran_total    += $total;
        }

        return view('resultado', compact('items', 'gran_subtotal', 'gran_iva', 'gran_total'));
    }
}