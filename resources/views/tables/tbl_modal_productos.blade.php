<img id="mostrarModalBtn" src="{{ asset('img/mas.png') }}" class="mas" alt="Mostrar Formulario" style="cursor: pointer;">

<div id="productoModal" class="modal-custom">
    <div class="modal-content-small">
        <span class="close-small">&times;</span>
        <h2>Seleccionar Producto</h2>
        <ul id="lista-productos">
            @foreach($productos as $producto)
                <li class="producto-item" data-producto-id="{{ $producto->id_producto_cb }}">
                    <img src="data:image/jpeg;base64,{{ $producto->imagen }}" alt="{{ $producto->nombre_producto }}">
                    <div class="producto-info">
                        <span>{{ $producto->nombre_producto }}</span>
                        <span>{{ $producto->precio_venta }} COP</span>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</div>

<script>
    var eliminarImgUrl = "{{ asset('img/borrar.png') }}";
</script>

