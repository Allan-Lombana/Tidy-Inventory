<div id="tablaCategorias">
    <table class="tabla-categoria">
    @php
        $categoriasChunked = $categorias->chunk(2);
    @endphp
    @if($categoriasChunked->isEmpty())
        <h2>No hay categorías registradas</h2>
    @else
    @foreach ($categoriasChunked as $chunk)
    <tr>
        @foreach ($chunk as $categoria)
            <td>
                <h3>{{ $categoria->nombre_categoria }}</h3>
                <img src="data:image/jpeg;base64,{{ base64_encode($categoria->imagen_categoria) }}" alt="Imagen {{ $categoria->nombre_categoria }}" onclick="cambiarCategoria('{{ $categoria->id_categoria }}', '{{ $categoria->nombre_categoria }}');">
            </td>
        @endforeach
    </tr>
    @endforeach
    @endif
    </table>
</div>

    <div id="tablaProductos" class="productos-tabla" style="display: none;">
    <img src="{{ asset('img/izquierda.png') }}" alt="Regresar" class="regresar-btn regresar-productos" onclick="regresarCategorias()">
        <h1 id="nombreCategoria" style="display: none;" ></h1>
        <h1 id="nombreC"></h1>
        <table class="inventario-tabla">
        <br>
        <table class="inventario-tabla">
    <thead>
    </thead>
    <tbody>
        @if($productos->isEmpty())
            <h2>No hay productos para mostrar</h2>
        @else
            @foreach ($productos as $producto)
                <tr class="producto" data-categoria="{{ $producto->categoriaFK }}">
                    <td class="imagen-tabla">
                        <img src="data:image/jpeg;base64,{{ base64_encode($producto->imagen) }}" alt="Imagen" class="imagen-p" onclick="abrirModal('{{ $producto->codigo_barras }}', '{{ $producto->nombre_producto }}', '{{ $producto->nombre_marca }}', '{{ $producto->nombre_categoria }}', '{{ $producto->precio_compra }}', '{{ $producto->precio_venta }}', '{{ $producto->cantidad_disponible }}', '{{ $producto->fecha_registro }}', '{{ $producto->fecha_caducidad }}')">
                    </td>
                    <td class="detalles-p">
                        <table class="detalles-tabla">
                            <tr><td class="info">{{ $producto->nombre_producto }}</td></tr>
                            <tr><td class="info">Precio: {{ $producto->precio_venta }} COP</td></tr>
                            <tr><td class="info">Cantidad disponible: {{ $producto->cantidad_disponible }}</td></tr>
                        </table>
                    </td>
                </tr>
            @endforeach
        @endif
    </tbody>
</table>
    
        </table>
    </div>
    <input type="hidden" id="categoriaSeleccionada" name="categoriaSeleccionada" value="">
    <input type="hidden" id="nombreSeleccionada" name="nombreSeleccionada" value="">