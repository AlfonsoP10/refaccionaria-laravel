<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Venta;
use App\Models\VentaDetalle;
use App\Models\Producto;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Cliente;


class VentaController extends Controller
{
    public function create()
    {
        $productos = Producto::where('activo', true)->get();
        $clientes = Cliente::where('activo', true)->get();

        return view('ventas.create', compact('productos', 'clientes'));
    }

public function store(Request $request)
{
    DB::beginTransaction();

    try {

        $venta = Venta::create([
            'cliente_id' => $request->cliente_id,
            'total' => $request->total
        ]);

        foreach ($request->productos as $p) {

            $producto = Producto::find($p['id']);

            if (!$producto) continue;

            if ($producto->stock < $p['cantidad']) {
                return back()->with('error', 'Stock insuficiente en ' . $producto->nombre);
            }

            $subtotal = $producto->precio * $p['cantidad'];

            VentaDetalle::create([
                'venta_id' => $venta->id,
                'producto_id' => $producto->id,
                'cantidad' => $p['cantidad'],
                'precio' => $producto->precio,
                'subtotal' => $subtotal
            ]);

            $producto->stock -= $p['cantidad'];
            $producto->save();
        }

        DB::commit();

        return redirect('/dashboard')->with('success', 'Venta guardada');

    } catch (\Exception $e) {

        DB::rollBack();

        return back()->with('error', 'Error: ' . $e->getMessage());
    }
}


    public function index()
    {
        $ventas = Venta::with('detalles.producto')->latest()->get();
        return view('ventas.index', compact('ventas'));
    }

    public function show($id)
    {
        $venta = Venta::with('detalles.producto')->findOrFail($id);
        return view('ventas.show', compact('venta'));
    }

    public function pdf($id)
    {
        $venta = \App\Models\Venta::with('detalles.producto')->findOrFail($id);

        $pdf = Pdf::loadView('ventas.pdf', compact('venta'));

        return $pdf->download('venta_'.$venta->id.'.pdf');
    }

}