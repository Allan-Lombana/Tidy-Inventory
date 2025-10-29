<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Venta;
use App\Models\Detallesdeventa;
use App\Models\Producto;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; 

class VentaController extends Controller
{

    //Funciónp para cargar la vista de ventas

    public function ventas()
    {
        $usuario = Auth::user();
        $id_usuario = $usuario->id_usuario;

        $productos = Producto::where('id_usuarioFK', $id_usuario)->where('estado', 'activo')
            ->get(['id_producto_cb', 'codigo_barras', 'nombre_producto', 'precio_venta', 'cantidad_disponible', 'imagen'])
            ->map(function ($producto) {
                $producto->imagen = base64_encode($producto->imagen);
                return $producto;
            });

            return view('home.venta', compact('productos'));
    }
    
    //Función para cargar la vista de ventas manuales

    public function ventas_manual()
    {
        $usuario = Auth::user();
        $id_usuario = $usuario->id_usuario;

        $productos = Producto::where('id_usuarioFK', $id_usuario)->where('estado', 'activo')
            ->get(['id_producto_cb', 'codigo_barras', 'nombre_producto', 'precio_venta', 'cantidad_disponible', 'imagen'])
            ->map(function ($producto) {
                $producto->imagen = base64_encode($producto->imagen);
                return $producto;
            });

            return view('home.venta2', compact('productos'));
    }

    //Función para guardar registros de la tabla ventas y detallesdeventa mediante el método post

    public function guardar_ventas(Request $request)
    {
        if (empty($request->productos) || !is_array($request->productos)) {
            return response()->json(['ERROR' => false, 'message' => 'No se han seleccionado productos.']);  
        }

        $usuario = Auth::user();
        $id_usuario = $usuario->id_usuario;
        $fecha_venta = now('America/Bogota');
        $total_venta = $request->total_venta; // Recoger el total de la venta desde el request

        DB::beginTransaction();

        try {
            $venta = new Venta();
            $venta->id_usuarioFK = $id_usuario;
            $venta->fecha_venta = $fecha_venta;
            $venta->estado = "activo";
            $venta->total_venta = $total_venta; // Guardar el total de la venta en la base de datos

            $venta->save();

            $id_venta = $venta->id_venta;

            foreach ($request->productos as $producto) {
                $detalleVenta = new Detallesdeventa();
                $detalleVenta->id_ventaFK = $id_venta;
                $detalleVenta->id_producto_cbFK = $producto['id_producto_cb'];
                $detalleVenta->fecha_subventa = $fecha_venta;
                $detalleVenta->cantidad_vendida = $producto['cantidad_vendida'];
                $detalleVenta->estado = "activo";
                $detalleVenta->save();
            }

            DB::commit();

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    //Función para guardar los registros manuales de la tabla ventas y detallesdeventa mediante el método post

    public function guardar_ventas_manual(Request $request)
    {
        if (empty($request->productos) || !is_array($request->productos)) {
            return response()->json(['success' => false, 'message' => 'No se han seleccionado productos.']);
        }

        $usuario = Auth::user();
        $id_usuario = $usuario->id_usuario;
        $fecha_venta = now('America/Bogota');
        DB::beginTransaction();

        try {
            $venta = new Venta();
            $venta->id_usuarioFK = $id_usuario;
            $venta->fecha_venta = $fecha_venta;
            $venta->estado = "activo";
            $venta->save();

            $id_venta = $venta->id_venta;
            $total_venta = 0;

            foreach ($request->productos as $producto) {
                $detalleVenta = new Detallesdeventa();
                $detalleVenta->id_ventaFK = $id_venta;
                $detalleVenta->id_producto_cbFK = $producto['id_producto_cb'];
                $detalleVenta->fecha_subventa = $fecha_venta;
                $detalleVenta->cantidad_vendida = $producto['cantidad_vendida'];
                $detalleVenta->estado = "activo";
                $detalleVenta->save();

                $producto_db = Producto::find($producto['id_producto_cb']);
                if ($producto_db) {
                    $total_venta += $producto_db->precio_venta * $producto['cantidad_vendida'];
                }
            }

            DB::commit();

            return response()->json(['success' => true, 'id_venta' => $id_venta, 'total_venta' => $total_venta]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}
