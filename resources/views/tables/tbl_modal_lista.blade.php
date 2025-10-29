<div id="productoModal" class="modal-custom">
    <div class="modal-content-small">
        <span class="close-small">&times;</span>
        <h2>Lista de productos</h2>
        <ul id="lista-productos">
            @foreach($productosOrdenados as $producto)
                <li class="producto-item" data-producto-id="{{ $producto->id_producto_cb }}">
                <img src="data:image/jpeg;base64,{{ base64_encode($producto->imagen) }}" class="img-datos">
                    <div class="producto-info">
                        <span>{{ $producto->nombre_producto }}</span>
                        <span>{{ $producto->cantidad_vendida }} C/U</span>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</div>

<script>
    var modal = document.getElementById("productoModal");
    var btn = document.getElementById("openModal");
    var span = document.getElementsByClassName("close-small")[0];

    btn.onclick = function() {
        modal.style.display = "block";
    }

    span.onclick = function() {
        modal.style.display = "none";
    }

    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }
</script>