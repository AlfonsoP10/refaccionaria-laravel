<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cotizacion;
use App\Models\CotizacionDetalle;
use App\Models\Producto;
use App\Models\Venta;
use App\Models\VentaDetalle;
use App\Models\Cliente;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class CotizacionController extends Controller
{
    /**
     * LISTA DE COTIZACIONES (OBLIGATORIO EN resource)
     */
    public function index()
    {
        $cotizaciones = Cotizacion::with('cliente')->latest()->get();

        return view('cotizaciones.index', compact('cotizaciones'));
    }

    /**
     * FORMULARIO CREAR COTIZACIÓN
     */
    public function create()
    {
        $productos = Producto::where('activo', true)->get();
        $clientes = Cliente::where('activo', true)->get();

        return view('cotizaciones.create', compact('productos', 'clientes'));
    }

    /**
     * GUARDAR COTIZACIÓN
     */
        public function store(Request $request)
    {
        if (Auth::user()->role == 'admin') {

            $request->validate([
                'cliente_id' => 'required'
            ]);

            $cliente_id = $request->cliente_id;

        }  else {

    $cliente = Cliente::where('user_id', Auth::id())->first();

    if (!$cliente) {
        return back()->with('error', 'No tienes perfil de cliente');
    }

    $cliente_id = $cliente->id;
}


        $cotizacion = Cotizacion::create([
            'cliente_id' => $cliente_id,
            'total' => $request->total
        ]);

        foreach ($request->productos as $p) {

            $producto = Producto::find($p['id']);
            if (!$producto) continue;

            $subtotal = $producto->precio * $p['cantidad'];

            CotizacionDetalle::create([
                'cotizacion_id' => $cotizacion->id,
                'producto_id' => $producto->id,
                'cantidad' => $p['cantidad'],
                'precio' => $producto->precio,
                'subtotal' => $subtotal
            ]);
        }

        return redirect('/cotizaciones');
    }



    /**
     * (OPCIONAL PERO RECOMENDADO)
     * VER DETALLE DE COTIZACIÓN
     */
    public function show($id)
    {
        $cotizacion = Cotizacion::with('cliente', 'detalles.producto')->findOrFail($id);

        return view('cotizaciones.show', compact('cotizacion'));
    }

    public function pdf($id)
{
    $cotizacion = Cotizacion::with('cliente', 'detalles.producto')->findOrFail($id);

    $pdf = Pdf::loadView('cotizaciones.pdf', compact('cotizacion'));

    return $pdf->download('cotizacion_'.$cotizacion->id.'.pdf');
}

public function convertirAVenta($id)
{
    $cotizacion = Cotizacion::with('detalles')->findOrFail($id);

    // 1. Crear venta
    $venta = Venta::create([
        'cliente_id' => $cotizacion->cliente_id,
        'total' => $cotizacion->total
    ]);

    // 2. Copiar productos
    foreach ($cotizacion->detalles as $d) {

        VentaDetalle::create([
            'venta_id' => $venta->id,
            'producto_id' => $d->producto_id,
            'cantidad' => $d->cantidad,
            'precio' => $d->precio,
            'subtotal' => $d->subtotal
        ]);

        // 3. Descontar stock
        $producto = Producto::find($d->producto_id);
        $producto->stock -= $d->cantidad;
        $producto->save();
    }

    return redirect('/ventas')->with('success', 'Venta creada desde cotización');
}


}
