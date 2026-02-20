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
        $producto = $request->input('producto');
        $cantidad = $request->input('cantidad');
        $precio_unitario = $request->input('precio_unitario');

        $iva_porcentaje = 0.19;

        $subtotal = $cantidad * $precio_unitario;
        $iva = $subtotal * $iva_porcentaje;
        $total = $subtotal + $iva;

        return view('resultado', compact('producto', 'cantidad', 'precio_unitario', 'subtotal', 'iva', 'total'));
    }
}