<h1>Ventas</h1>

@if($ventas->isEmpty())
    <h2>No hay ventas registradas</h2>
@else
    @foreach($ventas as $venta)
        <div class="venta-contenedor">
            <p><strong>Venta:</strong> {{ $venta->id_venta }}</p>
            <p><strong>Fecha:</strong> {{ \Carbon\Carbon::parse($venta->fecha_venta)->format('Y-m-d') }}</p>
            <p><strong>Hora:</strong> {{ \Carbon\Carbon::parse($venta->fecha_venta)->format('H:i:s') }}</p>
            <img src="{{ asset('img/borrar.png') }}" alt="Eliminar" class="imagen-por3" onclick="eliminarRecurso('{{ $venta->id_venta }}', 'venta', event)">
            <form id="form-eliminar-venta-{{ $venta->id_venta }}" action="{{ route('eliminar_producto', ['tipo' => 'venta', 'id' => $venta->id_venta]) }}" method="POST" style="display: none;">
                @csrf
                @method('DELETE')
            </form>
            <a href="{{ route('vista_actualizar_ventas', ['id_venta' => $venta->id_venta]) }}">
                <img src="{{ asset('img/editar.png') }}" alt="Editar" class="imagen-por">
            </a>
        </div>
    @endforeach
@endif

<br><br><br>
<h1 class="secret">hola</h1>
