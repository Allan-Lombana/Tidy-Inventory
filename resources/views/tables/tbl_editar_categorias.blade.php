<a href="{{ route('vista_actualizar') }}" class="regresar-btn2 regresar-productos">
    <img src="{{ asset('img/izquierda.png') }}" class="menu-img">
</a><br><br><br>
<a class="regresar_categorias" href="{{ route('vista_actualizar') }}">Regresar</a>
<table class="inventario-tabla">
    @foreach ($categorias as $categoria)
        <tr>
            <td class="imagen-tabla">
                <img src="data:image/jpeg;base64,{{ base64_encode($categoria->imagen_categoria) }}" alt="Imagen" class="imagen-p2">
            </td>
            <td class="detalles-p">
                <table class="detalles-tabla">
                    <tr><td class="info"><h3>{{ $categoria->nombre_categoria }}</h3></td></tr>

                    <tr class="fila-ajustes">
                        <td class="imagen-editar">
                            <img src="{{ asset('img/borrar.png') }}" alt="Eliminar" class="imagen-por3" onclick="eliminarProducto('categoria', '{{ $categoria->id_categoria }}', event)">
                            <form id="form-eliminar-{{ $categoria->id_categoria }}" action="{{ route('eliminar', ['tipo' => 'categoria', 'id' => $categoria->id_categoria]) }}" method="POST" style="display: none;">
                                @csrf
                                @method('DELETE')
                            </form>
                            <img src="{{ asset('img/editar.png') }}" alt="Editar" class="imagen-por" data-id="{{ $categoria->id_categoria }}"
                                data-nombre="{{ $categoria->nombre_categoria }}">
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    @endforeach
</table>
    @if ($categorias->isEmpty())
        <tr><td colspan="2"><h2>No hay categorías registradas</h2></td></tr>
    @endif
