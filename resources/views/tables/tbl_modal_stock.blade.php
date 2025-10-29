<div id="agregarStockModal" class="modal-productos3">
    <div class="modal-content-small2">
        <span class="close-small" onclick="cerrarModal()">&times;</span>
        <h2>Agregar Stock</h2><br>
        <form id="formAgregarStock" action="{{ route('productos.guardar') }}" method="POST">
            @csrf
            <input type="hidden" name="tipo_formulario" value="movimiento">

            <input type="hidden" name="id_producto_cbFK" id="id_producto_cbFK_modal" value="">
            

            <p id="productoID" style="display: none;">ID del Producto: <span id="mostrarIdProducto"></span></p>

            
            <p>
                <label for="cantidad">Cantidad a agregar:</label>
                <input type="number" name="cantidad" id="cantidad_modal" class="input-cantidad" required> <br>
            </p>
            
            <button type="submit">Agregar Stock</button>
        </form>
    </div>
</div>

