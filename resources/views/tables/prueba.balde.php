<body class="color_blanco">
<a href="{{ route('vista_actualizar') }}" class="regresar-btn2 regresar-productos">
    <img src="{{ asset('img/izquierda.png') }}" class="menu-img">
</a><br><br>

<h2>Productos de la venta</h2>

@if($productosConDetalles->isEmpty())
    <p>No hay productos para mostrar.</p>
@else
    @foreach($productosConDetalles as $producto)
        <table class="inventario-tabla">
            <tr>
                <td class="imagen-tabla">
                    <img src="data:image/jpeg;base64,{{ base64_encode($producto->imagen) }}" alt="Imagen" class="imagen-p">
                </td>
                <td class="detalles-p">
                    <table class="detalles-tabla">
                        <tr>
                            <td class="info">{{ $producto->nombre_producto }}</td>
                        </tr>
                        <tr>
                            <td class="info">Precio: {{ $producto->precio_venta }} COP</td>
                        </tr>
                        <tr>
                            <td class="info">Cantidad disponible: {{ $producto->cantidad_disponible }}</td>
                        </tr>
                        <tr class="fila-ajustes">
                            <td class="imagen-editar">
                                <img src="{{ asset('img/borrar.png') }}" alt="Eliminar" class="imagen-por">
                                <img src="{{ asset('img/editar.png') }}" alt="Editar" class="imagen-por" data-id="{{ $producto->id_detalles_venta }}" onclick="abrirModal(this)">
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    @endforeach
@endif

<div id="editarModal" class="modal-productos3">
    <div class="modal-content-small2">
        <span class="close-small" onclick="cerrarModal()">&times;</span>
        <h2>Editar venta</h2><br>
        <form id="formEditarVenta" action="{{ route('actualizar_venta', ['id_detalles_venta' => 0]) }}" method="POST">
            @csrf
            @method('PUT')

            <p style="display: none;">ID Detalle Venta: <span id="detalleVentaIdModal"></span></p>
            
            <input type="hidden" name="id_detalles_venta" id="id_detalles_venta_modal">
            <p>
            <label for="cantidad_vendida">Cantidad Vendida:</label>
            <input type="number" name="cantidad_vendida" id="cantidad_vendida_modal" class="input-cantidad" required> <br>
            </p>
            <button type="submit">Guardar Cambios</button>
        </form>
    </div>
</div>

<script src="{{ asset('js/modal_detalles_venta.js') }}"></script>
</body>