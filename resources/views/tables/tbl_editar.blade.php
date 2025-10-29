<a href="{{ route('vista_categoriasYmarcas') }}" style="color: #fff;" >Ingrese aquí para actualizar categorías/marcas</a><br>

<br>
<table class="inventario-tabla">
    @foreach ($productos as $producto)
        @php
            $categoriaActual = $producto->categoria;
        @endphp
        <tr>
            <td class="imagen-tabla">
                <img src="data:image/jpeg;base64,{{ base64_encode($producto->imagen) }}" alt="Imagen" class="imagen-p">
            </td>
            <td class="detalles-p">
                <table class="detalles-tabla">
                    <tr><td class="info">{{ $producto->nombre_producto }}</td></tr>
                    <tr><td class="info">Precio: {{ $producto->precio_venta }} COP</td></tr>
                    <tr><td class="info">Cantidad disponible: {{ $producto->cantidad_disponible }}</td></tr>
                    <tr class="fila-ajustes">
                        <td class="imagen-editar">
                            <img src="{{ asset('img/borrar.png') }}" alt="Eliminar" class="imagen-por2" onclick="eliminarRecurso('{{ $producto->id_producto_cb }}', 'producto', event)">
                            <form id="form-eliminar-{{ $producto->id_producto_cb }}" action="{{ route('eliminar_producto', ['tipo' => 'producto', 'id' => $producto->id_producto_cb]) }}" method="POST" style="display: none;">
                                @csrf
                                @method('DELETE')
                            </form>
                            <img src="{{ asset('img/editar.png') }}" alt="Editar" class="imagen-por" data-id="{{ $producto->id_producto_cb }}"
                                data-nombre="{{ $producto->nombre_producto }}"
                                data-marca="{{ $producto->marcaFK }}"
                                data-categoria="{{ $producto->categoriaFK }}"
                                data-precio-compra="{{ $producto->precio_compra }}"
                                data-precio-venta="{{ $producto->precio_venta }}"
                                data-cantidad-disponible="{{ $producto->cantidad_disponible }}"
                                data-fecha-caducidad="{{ $producto->fecha_caducidad }}">
                                <img src="{{ asset('img/mas.png') }}" alt="Agregar Stock" class="imagen-por3" onclick="abrirModalAgregarStock('{{ $producto->id_producto_cb }}')">
                        </td>
                    </tr>
                    
                </table>
            </td>
        </tr>
    @endforeach
</table>
    @if ($productos->isEmpty())
        <tr><td colspan="2"><h2>No productos registrados</h2></td></tr>
    @endif

