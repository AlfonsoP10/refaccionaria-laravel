<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Venta;
use App\Models\Producto;
use App\Models\Cliente;
use App\Models\Cotizacion;

class DashboardController extends Controller
{
    public function index()
    {
        // 🔥 Ventas de HOY (forma correcta y robusta)
        $ventasHoy = Venta::whereBetween('created_at', [
            now()->startOfDay(),
            now()->endOfDay()
        ])->sum('total');

        // 🔥 Ventas de la semana
        $ventasSemana = Venta::whereBetween('created_at', [
            now()->startOfWeek(),
            now()->endOfWeek()
        ])->sum('total');

        // 🔥 Contadores generales
        $clientes = Cliente::count();
        $cotizaciones = Cotizacion::count();
        $productos = Producto::count();

        // 🔥 Productos con bajo stock (cantidad)
        $productosBajos = Producto::where('stock', '<=', 5)->count();

        return view('dashboard', compact(
            'ventasHoy',
            'ventasSemana',
            'clientes',
            'cotizaciones',
            'productos',
            'productosBajos'
        ));
    }
}
