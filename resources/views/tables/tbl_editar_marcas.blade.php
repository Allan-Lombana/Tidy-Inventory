<a href="{{ route('vista_actualizar') }}" class="regresar-btn2 regresar-productos">
    <img src="{{ asset('img/izquierda.png') }}" class="menu-img">
</a><br><br><br>
<a class="regresar_categorias" href="{{ route('vista_actualizar') }}">Regresar</a>
<table class="inventario-tabla">
    @foreach ($marcas as $marca)
        <tr>
            <td class="imagen-tabla">
                <img src="data:image/jpeg;base64,{{ base64_encode($marca->imagen_marca) }}" alt="Imagen" class="imagen-p2">
            </td>
            <td class="detalles-p">
                <table class="detalles-tabla">
                    <tr><td class="info"><h3>{{ $marca->nombre_marca }}</h3></td></tr>

                    <tr class="fila-ajustes">
                        <td class="imagen-editar">
                            <img src="{{ asset('img/borrar.png') }}" alt="Eliminar" class="imagen-por3" onclick="eliminarProducto('marca', '{{ $marca->id_marca }}', event)">
                            <form id="form-eliminar-{{ $marca->id_marca }}" action="{{ route('eliminar', ['tipo' => 'marca', 'id' => $marca->id_marca]) }}" method="POST" style="display: none;">
                                @csrf
                                @method('DELETE')
                            </form>
                            <img src="{{ asset('img/editar.png') }}" alt="Editar" class="imagen-por2" data-id2="{{ $marca->id_marca }}"
                                data-nombre2="{{ $marca->nombre_marca }}">
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    @endforeach
</table>
    @if ($marcas->isEmpty())
        <tr><td colspan="2"><h1>No hay marcas registradas</h1></td></tr>
    @endif
