<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Venta;
use Carbon\Carbon;

class PDFController extends Controller
{
    
    //Función para cargar los datos de cantidad vendida y ganancias en un archivo PDF

    public function generarPDF()
    {
        $usuario = Auth::user();
        $id_usuario = $usuario->id_usuario;

        $mesActual = Carbon::now()->month;
        $añoActual = Carbon::now()->year;

        $primerDiaDelMes = Carbon::create($añoActual, $mesActual, 1);
        $ultimoDiaDelMes = $primerDiaDelMes->copy()->endOfMonth();
        $diasDelMes = [];

        for ($dia = $primerDiaDelMes; $dia <= $ultimoDiaDelMes; $dia->addDay()) {
            $diasDelMes[$dia->format('Y-m-d')] = [
                'fecha' => $dia->format('d-m-Y'),
                'total_venta' => 0,
                'total_venta2' => 0
            ];
        }

        $ventasPorDia = Venta::selectRaw('DATE(fecha_venta) as fecha, SUM(total_venta) as total_venta, SUM(total_venta2) as total_venta2')
            ->whereYear('fecha_venta', $añoActual)
            ->whereMonth('fecha_venta', $mesActual)
            ->where('id_usuarioFK', $id_usuario)->where('estado', 'activo')
            ->groupByRaw('DATE(fecha_venta)')
            ->orderBy('fecha', 'asc')
            ->get();

        foreach ($ventasPorDia as $venta) {
            $fecha = $venta->fecha;
            if (isset($diasDelMes[$fecha])) {
                $diasDelMes[$fecha]['total_venta'] = $venta->total_venta;
                $diasDelMes[$fecha]['total_venta2'] = $venta->total_venta2;
            }
        }

        $data = [
            'diasDelMes' => $diasDelMes,
            'mes' => Carbon::now()->locale('es')->isoFormat('MMMM Y')
        ];

        $pdf = Pdf::loadView('pdf.reporte_mensual', $data);

        return $pdf->stream('reporte_mensual.pdf');
    }
}
