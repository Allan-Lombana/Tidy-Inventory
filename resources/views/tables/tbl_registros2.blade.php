<div class="datos-container">
    <h2 class="text-datos">Promedio cantidad vendida</h2>
    <table class="datos">
        <tr>
            <th>Día <br> <img src="{{ asset('img/hoy.png') }}" class="img-datos"></th>
            <th>Semana <br> <img src="{{ asset('img/semana.png') }}" class="img-datos"></th>
            <th>Mes <br> <img src="{{ asset('img/mes.png') }}" class="img-datos"></th>
        </tr>
        <tr>
            <th>{{ $promedioVentasPorDia }} C/U</th>
            <th>{{ $promedioVentasPorSemana }} C/U</th>
            <th>{{ $promedioVentasPorMes }} C/U</th>
        </tr>
    </table>
</div>

<h2 class="text-datos">Promedio de ganancias</h2>
<div class="datos-container">
    <table class="datos">
        <tr>
            <th>Día <br> <img src="{{ asset('img/hoy.png') }}" class="img-datos"></th>
            <th>Semana <br> <img src="{{ asset('img/semana.png') }}" class="img-datos"></th>
            <th>Mes <br> <img src="{{ asset('img/mes.png') }}" class="img-datos"></th>
        </tr>
        <tr>
            <th>{{ $promedioGananciasPorDia }} COP</th>
            <th>{{ $promedioGananciasPorSemana }} COP</th>
            <th>{{ $promedioGananciasPorMes }} COP</th>
        </tr>
    </table>
</div>

<h2 class="text-datos">Producto más & menos vendido</h2>
<div class="datos-container">
    <table class="datos">
        <tr>
            <th>{{ $productoMasVendidoData->nombre_producto }} <br> 
                <img src="data:image/jpeg;base64,{{ base64_encode($productoMasVendidoData->imagen) }}" class="img-datos">
            </th>
            <th>{{ $productoMenosVendidoData->nombre_producto }} <br> 
                <img src="data:image/jpeg;base64,{{ base64_encode($productoMenosVendidoData->imagen) }}" class="img-datos">
            </th>
        </tr>
        <tr>
            <th>{{ $cantidadMasVendida }} C/U</th>
            <th>{{ $cantidadMenosVendida }} C/U</th>
        </tr>
        <tr>
            <th colspan="2">
                <button class="btn-modal" id="openModal">Lista de productos</button>
            </th>
        </tr>
    </table>
</div>
<br><br>
<div class="datos-container">
    <table class="datos">
        <tr>
        <a href="{{ route('generar.reporte.mensual') }}" class="btn-primary-custom" target="_blank">Imprimir Reporte Ventas</a>
        </tr>
    </table>
</div>