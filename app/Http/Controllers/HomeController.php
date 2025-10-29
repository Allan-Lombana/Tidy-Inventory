<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Venta;
use App\Models\Detallesdeventa;
use App\Models\Categoria;
use App\Models\Marca;
use App\Models\Movimiento;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class HomeController extends Controller
{
    
    //Función para cargar la vista de inicio

    public function inicio()
    {
        return view('home.inicio');
    }

    //Función para cargar la vista de contacto

    public function contacto()
    {
        return view('home.contacto');
    }

    //Función para cargar la vista de ventas

    public function ventas()
    {      
        return view('home.ventas'); 
    }

    //Función para cargar la vista de inventarios

    public function inventario()
    {   
        $usuario = Auth::user();
        $id_usuario = $usuario->id_usuario;
        $productos = Producto::select('productos.*', 'categorias.nombre_categoria', 'marcas.nombre_marca')
        ->join('categorias', 'productos.categoriaFK', '=', 'categorias.id_categoria')
        ->join('marcas', 'productos.marcaFK', '=', 'marcas.id_marca')
        ->where('productos.id_usuarioFK', $id_usuario)->where('productos.estado', 'activo')
        ->get();
        $categorias = Categoria::where('codigoCU', $id_usuario)->where('estado', 'activo')->get();
        return view('home.inventario', compact('productos', 'categorias'));
    }

    //Función para cargar la vista de actualizar

    public function actualizar()
    {
        $usuario = Auth::user();
        $id_usuario = $usuario->id_usuario;
    
        $productos = Producto::where('id_usuarioFK', $id_usuario)->where('estado', 'activo')->get();
        $categorias = Categoria::where('codigoCU', $id_usuario)->where('estado', 'activo')->get();
        $marcas = Marca::where('codigoMU', $id_usuario)->where('estado', 'activo')->get();
        $ventas = Venta::where('id_usuarioFK', $id_usuario)->where('estado', 'activo')->orderBy('fecha_venta', 'desc')->get();
    
        return view('home.actualizar', compact('productos', 'categorias', 'marcas', 'ventas'));
    }
    
    //Función cargar la vista de actualizar los detallesdeventas

    public function actualizar_ventas($id_venta)
    {
        $usuario = Auth::user();
        $id_usuario = $usuario->id_usuario;
        $detallesVentas = DetallesDeVenta::where('id_ventaFK', $id_venta)->where('estado', 'activo')->get();

        $productosConDetalles = collect();

        foreach ($detallesVentas as $detalle) {
            $producto = Producto::where('id_producto_cb', $detalle->id_producto_cbFK)->first();

            if ($producto) {
                $producto->id_detalles_venta = $detalle->id_detalles_venta;
                $producto->cantidad_vendida = $detalle->cantidad_vendida; 
                $productosConDetalles->push($producto);
            }
        }

        return view('home.actualizar_ventas', compact('detallesVentas', 'productosConDetalles'));
    }

    //Función para actualizar los registros de detallesdeventas mediante el método put

    public function updateVentas(Request $request, $id_detalles_venta)
    {
        $detalleVenta = DetallesDeVenta::findOrFail($id_detalles_venta);
        $detalleVenta->cantidad_vendida = $request->input('cantidad_vendida');
        $detalleVenta->save();

        return back()->with('success7', 'Registro actualizado correctamente.');
    }

    //Función para agregar registros de la tabla productos y movimientos mediante el método post

    public function guardar(Request $request){
    
        $usuario = Auth::user();
        $id_usuario = $usuario->id_usuario;
        $tipoFormulario = $request->input('tipo_formulario');

        if ($tipoFormulario === 'producto') {
            $producto = new Producto();
            $producto->codigo_barras = $request->input('codigo_barras');
            $producto->id_usuarioFK = $id_usuario;
            $producto->nombre_producto = $request->input('nombre_producto');
            $producto->marcaFK = $request->input('marca');
            $producto->categoriaFK = $request->input('categoria');
            $producto->precio_compra = $request->input('precio_compra');
            $producto->precio_venta = $request->input('precio_venta');
            $producto->cantidad_disponible = $request->input('cantidad_disponible');
            $producto->fecha_registro = now();
            $producto->fecha_caducidad = $request->input('fecha_caducidad');
            $producto->estado = "activo";

            if ($request->hasFile('imagen')) {
                $imagen = $request->file('imagen');
                $producto->imagen = file_get_contents($imagen->getRealPath());
            } else {
                $ImagenPorDefectoProducto = public_path('img/defecto.jpg');
                $producto->imagen = file_get_contents($ImagenPorDefectoProducto);
            }

            $producto->save();

            return redirect('/home/actualizar')->with('success', 'Producto guardado correctamente.');

        } elseif ($tipoFormulario === 'movimiento') {
            $movimiento = new Movimiento();
            $movimiento->id_producto_cbFK = $request->input('id_producto_cbFK');
            $movimiento->cantidad = $request->input('cantidad');
            
            $movimiento->save();

            return redirect('/home/actualizar')->with('success', 'Movimiento registrado correctamente.');
        }
    } 

    //Función para actualizar los registros de la tabla productos mediante el método put

    public function update(Request $request, $id)
    {
        $producto = Producto::findOrFail($id);

        $producto->nombre_producto = $request->input('nombre');
        $producto->marcaFK = $request->input('marca');
        $producto->categoriaFK = $request->input('categoria');
        $producto->precio_compra = $request->input('precio_compra');
        $producto->precio_venta = $request->input('precio_venta');
        $producto->cantidad_disponible = $request->input('cantidad_disponible');
        $producto->fecha_caducidad = $request->input('fecha_caducidad');

        if ($request->hasFile('imagen')) {
            $imagen = $request->file('imagen');
            $producto->imagen = file_get_contents($imagen->getRealPath());
        }

        $producto->save();
        
        return redirect('/home/actualizar')->with('success2', 'Producto actualizado correctamente.');
    }


    //Función para desactivar los registros de la tabla productos y venta mediante el método delete

    public function eliminar_producto($tipo, $id)
    {
        if ($tipo === 'producto') {
            $producto = Producto::findOrFail($id);
            $producto->estado = 'inactivo';  
            $producto->save();

            DetallesDeVenta::where('id_producto_cbFK', $id)->update(['estado' => 'inactivo']);

            return redirect()->back()->with('success', 'Producto eliminado correctamente');

        } elseif ($tipo === 'venta') {
            $venta = Venta::findOrFail($id);
            $venta->estado = 'inactivo';  
            $venta->save();

            DetallesDeVenta::where('id_ventaFK', $id)->update(['estado' => 'inactivo']);

            return redirect()->back()->with('success', 'Venta y detalles de venta eliminados correctamente');
        }
    }

    //Función para desactivar los registros de la tabla detallesdeventa mediante el métdo delete

    public function desactivarDetallesVenta($id_detalles_venta)
    {
        $detalleVenta = DetallesDeVenta::findOrFail($id_detalles_venta);
        $detalleVenta->estado = 'inactivo';
        $detalleVenta->save();

        return back()->with('great', 'El detalle de la venta ha sido desactivado correctamente.');
    }


    //Función para cargar la vista de registros con todos los tipos de estadisticas

    public function registros(){

        $usuario = Auth::user();
        $id_usuario = $usuario->id_usuario;
        $productos = Producto::where('id_usuarioFK', $id_usuario)->where('estado', 'activo')->get();
 
        
        //---------------------------------------------------------------------------------------------------------------------//
        //Variables para establecer días, semanas y meses

        $hoy = now('America/Bogota')->format('Y-m-d');
        $ayer = now('America/Bogota')->subDay()->format('Y-m-d');
        $primerDiaSemana = date('Y-m-d', strtotime('last monday', strtotime($hoy)));
        $ultimoDiaSemana = date('Y-m-d', strtotime('next sunday', strtotime($hoy)));
        $fechaHaceDiezDias = now('America/Bogota')->subDays(10)->format('Y-m-d');
        $inicioMes = now('America/Bogota')->startOfMonth()->format('Y-m-d');
        $finMes = now('America/Bogota')->endOfMonth()->format('Y-m-d');
        $startOfMonth = now()->startOfMonth()->toDateString();
        $endOfToday = now()->toDateString(); 


        $primerDiaSemanaActual = now('America/Bogota')->startOfWeek()->format('Y-m-d');
        $semanas = collect();
        for ($i = 0; $i < 4; $i++) {
            $inicioSemana = now('America/Bogota')->startOfWeek()->subWeeks($i)->format('Y-m-d');
            $finSemana = now('America/Bogota')->endOfWeek()->subWeeks($i)->format('Y-m-d');
            $semanas->push(['inicio' => $inicioSemana, 'fin' => $finSemana]);
        }

        $meses = collect();
        for ($i = 0; $i < 4; $i++) {
            $inicioMes = now('America/Bogota')->startOfMonth()->subMonths($i)->format('Y-m-d');
            $finMes = now('America/Bogota')->endOfMonth()->subMonths($i)->format('Y-m-d');
            $meses->push(['inicio' => $inicioMes, 'fin' => $finMes]);
        }

        //FIN
        //---------------------------------------------------------------------------------------------------------------------//


        //---------------------------------------------------------------------------------------------------------------------//
        //Calcular el total vendido del día actual, el día anterior y en toda la semana

        $totalHoy = Venta::where('id_usuarioFK', $id_usuario)->where('estado', 'activo')
            ->whereDate('fecha_venta', $hoy)
            ->sum('total_venta');

        $totalAyer = Venta::where('id_usuarioFK', $id_usuario)->where('estado', 'activo')
            ->whereDate('fecha_venta', $ayer)
            ->sum('total_venta');

        $totalSemana = Venta::where('id_usuarioFK', $id_usuario)->where('estado', 'activo')
            ->whereBetween('fecha_venta', [$primerDiaSemana, $ultimoDiaSemana])
            ->sum('total_venta');

        //FIN
        //---------------------------------------------------------------------------------------------------------------------//


        //---------------------------------------------------------------------------------------------------------------------//
        //Calcular el total de las ganancias del día actual, el día anterior y en toda la semana

        $total2Hoy = Venta::where('id_usuarioFK', $id_usuario)->where('estado', 'activo')
            ->whereDate('fecha_venta', $hoy)
            ->sum('total_venta2');

        $total2Ayer = Venta::where('id_usuarioFK', $id_usuario)->where('estado', 'activo')
            ->whereDate('fecha_venta', $ayer)
            ->sum('total_venta2');

        $total2Semana = Venta::where('id_usuarioFK', $id_usuario)->where('estado', 'activo')
            ->whereBetween('fecha_venta', [$primerDiaSemana, $ultimoDiaSemana])
            ->sum('total_venta2');

        $diferenciaHoy = $totalHoy - $total2Hoy;
        $diferenciaAyer = $totalAyer - $total2Ayer;
        $diferenciaSemana = $totalSemana - $total2Semana;

        //FIN
        //---------------------------------------------------------------------------------------------------------------------//


        //---------------------------------------------------------------------------------------------------------------------//
        //Calcular la cantidad vendida unitaria del día actual, el dpia anterior y en toda la semana

        $cantidadHoy = Detallesdeventa::join('ventas', 'DetallesDeVentas.id_ventaFK', '=', 'ventas.id_venta')->where('DetallesDeVentas.estado', 'activo')
            ->where('ventas.id_usuarioFK', $id_usuario)
            ->whereDate('fecha_subventa', $hoy)
            ->sum('cantidad_vendida');

        $cantidadAyer = Detallesdeventa::join('ventas', 'DetallesDeVentas.id_ventaFK', '=', 'ventas.id_venta')->where('DetallesDeVentas.estado', 'activo')
            ->where('ventas.id_usuarioFK', $id_usuario)
            ->whereDate('fecha_subventa', $ayer)
            ->sum('cantidad_vendida');

        $cantidadSemana = Detallesdeventa::join('ventas', 'DetallesDeVentas.id_ventaFK', '=', 'ventas.id_venta')->where('DetallesDeVentas.estado', 'activo')
            ->where('ventas.id_usuarioFK', $id_usuario)
            ->whereBetween('fecha_subventa', [$primerDiaSemana, $ultimoDiaSemana])
            ->sum('cantidad_vendida');

        //FIN
        //---------------------------------------------------------------------------------------------------------------------//


        //---------------------------------------------------------------------------------------------------------------------//
        //Calcular el promedio de las ventas por día, por semana y por mes

        $ventasPorDia = Detallesdeventa::join('ventas', 'DetallesDeVentas.id_ventaFK', '=', 'ventas.id_venta')->where('DetallesDeVentas.estado', 'activo')
            ->where('ventas.id_usuarioFK', $id_usuario)
            ->whereBetween('fecha_subventa', [$fechaHaceDiezDias, $hoy])
            ->selectRaw('DATE(fecha_subventa) as fecha, SUM(cantidad_vendida) as total_cantidad')
            ->groupBy('fecha')
            ->get();

        $sumaTotalVentas = $ventasPorDia->sum('total_cantidad');
        $diasConsiderados = 10; 
        $promedioVentasPorDia = $sumaTotalVentas / $diasConsiderados;

        $ventasPorSemana = $semanas->map(function($semana) use ($id_usuario) {
            return Detallesdeventa::join('ventas', 'DetallesDeVentas.id_ventaFK', '=', 'ventas.id_venta')->where('DetallesDeVentas.estado', 'activo')
                ->where('ventas.id_usuarioFK', $id_usuario)
                ->whereBetween('fecha_subventa', [$semana['inicio'], $semana['fin']])
                ->sum('cantidad_vendida');
        });

        $sumaTotalVentas = $ventasPorSemana->sum();
        $numeroSemanas = $ventasPorSemana->count();
        $promedioVentasPorSemana = $sumaTotalVentas / $numeroSemanas;

        $ventasPorMes = $meses->map(function($mes) use ($id_usuario) {
            return Detallesdeventa::join('ventas', 'DetallesDeVentas.id_ventaFK', '=', 'ventas.id_venta')->where('DetallesDeVentas.estado', 'activo')
                ->where('ventas.id_usuarioFK', $id_usuario)
                ->whereBetween('fecha_subventa', [$mes['inicio'], $mes['fin']])
                ->sum('cantidad_vendida');
        });

        $sumaTotalVentas = $ventasPorMes->sum();
        $numeroMeses = $ventasPorMes->count();
        $promedioVentasPorMes = $sumaTotalVentas / $numeroMeses;

        //FIN
        //---------------------------------------------------------------------------------------------------------------------//


        //---------------------------------------------------------------------------------------------------------------------//
        //Calcular el promedio de las ganancias por día, por semana y por mes

        $gananciasPorDia = Venta::where('id_usuarioFK', $id_usuario)->where('estado', 'activo')
            ->whereBetween('fecha_venta', [$fechaHaceDiezDias, $hoy])
            ->selectRaw('DATE(fecha_venta) as fecha, SUM(total_venta2) as total_ganancias')
            ->groupBy('fecha')
            ->get();

        $sumaTotalGanancias = $gananciasPorDia->sum('total_ganancias');
        $diasConsiderados = 10; 
        $promedioGananciasPorDia = $sumaTotalGanancias / $diasConsiderados;

        $gananciasPorSemana = $semanas->map(function($semana) use ($id_usuario) {
            return Venta::where('id_usuarioFK', $id_usuario)->where('estado', 'activo')
                ->whereBetween('fecha_venta', [$semana['inicio'], $semana['fin']])
                ->sum('total_venta2');
        });

        $sumaTotalGanancias = $gananciasPorSemana->sum();
        $numeroSemanas = $gananciasPorSemana->count();
        $promedioGananciasPorSemana = $sumaTotalGanancias / $numeroSemanas;

        $gananciasPorMes = $meses->map(function($mes) use ($id_usuario) {
            return Venta::where('id_usuarioFK', $id_usuario)->where('estado', 'activo')
                ->whereBetween('fecha_venta', [$mes['inicio'], $mes['fin']])
                ->sum('total_venta2');
        });

        $sumaTotalGanancias = $gananciasPorMes->sum();
        $numeroMeses = $gananciasPorMes->count();
        $promedioGananciasPorMes = $sumaTotalGanancias / $numeroMeses;

        //FIN
        //---------------------------------------------------------------------------------------------------------------------//


        //---------------------------------------------------------------------------------------------------------------------//
        //Calcular la cantidad vendida de cada producto y obtener el producto más y menos vendido, sumado a una lista de todos los
        //productos ordenados de mayor a menor en función a su cantidad vendida

        $ventasPorProducto = DetallesDeVenta::select('id_producto_cbFK', DB::raw('SUM(cantidad_vendida) as cantidad_vendida'))
            ->join('ventas', 'DetallesDeVentas.id_ventaFK', '=', 'ventas.id_venta')
            ->where('ventas.id_usuarioFK', $id_usuario)->where('DetallesDeVentas.estado', 'activo')
            ->groupBy('id_producto_cbFK')
            ->get()
            ->keyBy('id_producto_cbFK');
    
        $productosConVentas = $productos->map(function ($producto) use ($ventasPorProducto) {
            $producto->cantidad_vendida = $ventasPorProducto->get($producto->id_producto_cb, (object) ['cantidad_vendida' => 0])->cantidad_vendida;
            return $producto;
        });

        $productosOrdenados = $productosConVentas->sortByDesc('cantidad_vendida');
        $productoMasVendido = $productosOrdenados->first();
        $cantidadMasVendida = $productoMasVendido ? $productoMasVendido->cantidad_vendida : 0;
        $productoMenosVendido = $productosOrdenados->last();
        $cantidadMenosVendida = $productoMenosVendido ? $productoMenosVendido->cantidad_vendida : 0;
        $productoMasVendidoData = $productoMasVendido ? Producto::find($productoMasVendido->id_producto_cb) : null;
        $productoMenosVendidoData = $productoMenosVendido ? Producto::find($productoMenosVendido->id_producto_cb) : null;

        //FIN
        //---------------------------------------------------------------------------------------------------------------------//

        return view('home.estadisticas', [
            'productos' => $productos,
            'totalHoy' => $totalHoy,
            'totalAyer' => $totalAyer,
            'totalSemana' => $totalSemana,
            'diferenciaHoy' => $diferenciaHoy,
            'diferenciaAyer' => $diferenciaAyer,
            'diferenciaSemana' => $diferenciaSemana,
            'cantidadHoy' => $cantidadHoy,
            'cantidadAyer' => $cantidadAyer,
            'cantidadSemana' => $cantidadSemana,
            'promedioVentasPorDia' => $promedioVentasPorDia,
            'promedioVentasPorSemana' => $promedioVentasPorSemana,
            'promedioVentasPorMes' => $promedioVentasPorMes,
            'promedioGananciasPorDia' => $promedioGananciasPorDia,
            'promedioGananciasPorSemana' => $promedioGananciasPorSemana,
            'promedioGananciasPorMes' => $promedioGananciasPorMes,
            'productoMasVendidoData' => $productoMasVendidoData,
            'productoMenosVendidoData' => $productoMenosVendidoData,
            'cantidadMasVendida' => $cantidadMasVendida,
            'cantidadMenosVendida' => $cantidadMenosVendida,
            'productosOrdenados' => $productosOrdenados
        ]);
    }    
}