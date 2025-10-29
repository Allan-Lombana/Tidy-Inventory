<body class="color_blanco">
<a href="{{ route('vista_actualizar') }}" class="regresar-btn2 regresar-productos">
    <img src="{{ asset('img/izquierda.png') }}" class="menu-img">
</a><br><br>
<a class="regresar_categorias" href="{{ route('vista_actualizar') }}">Regresar</a>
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
                                <img src="{{ asset('img/borrar.png') }}" alt="Eliminar" class="imagen-por2" onclick="eliminarDetalle('{{ $producto->id_detalles_venta }}', event)">
                                <form id="form-eliminar-detalle-{{ $producto->id_detalles_venta }}" action="{{ route('eliminar_venta', ['id_detalles_venta' => $producto->id_detalles_venta]) }}" method="POST" style="display: none;">
                                    @csrf
                                    @method('PUT') 
                                </form>

                                <img src="{{ asset('img/editar.png') }}" alt="Editar" class="imagen-por"
                                    data-id="{{ $producto->id_detalles_venta }}"
                                    data-cantidad="{{ $producto->cantidad_vendida }}"
                                    onclick="abrirModal(this)">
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
<script>
    
    function abrirModal(element) {
        const idDetallesVenta = element.getAttribute('data-id');
        const cantidadVendida = element.getAttribute('data-cantidad');

        const form = document.getElementById('formEditarVenta');
        const actionUrl = "{{ route('actualizar_venta', ['id_detalles_venta' => ':id']) }}".replace(':id', idDetallesVenta);
        form.action = actionUrl; 

        document.getElementById('id_detalles_venta_modal').value = idDetallesVenta;

        document.getElementById('cantidad_vendida_modal').value = cantidadVendida;

        document.getElementById('detalleVentaIdModal').textContent = idDetallesVenta;

        document.getElementById('editarModal').style.display = 'block';
    }

    function cerrarModal() {
        document.getElementById('editarModal').style.display = 'none';
    }

</script>
</body>