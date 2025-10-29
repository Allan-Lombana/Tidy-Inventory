<div id="modalProductos" class="modal-productos">
        <span class="close-productos" id="cerrarModalProductos">&times;</span>
            <h2>Nuevo producto</h2>
            <form action="{{ route('productos.guardar') }}" method="POST" enctype="multipart/form-data" class="formularioP">
            @csrf

            <input type="hidden" name="tipo_formulario" value="producto">

            <label for="codigo_barras">Código de Barras:</label>
            <input type="number" name="codigo_barras" placeholder="Insertar código de barras" required><br><br>
                
            <label for="nombre_producto">Nombre del Producto:</label>
            <input type="text" name="nombre_producto" placeholder="Insertar nombre" required><br><br>
                
            <label for="marca">Marca:</label>
            <select name="marca" required>
                <option value="" disabled selected hidden>Seleccionar</option>
                @foreach ($marcas as $marca)
                    <option value="{{ $marca->id_marca }}">{{ $marca->nombre_marca }}</option>
                @endforeach
            </select><br><br>
                
            <label for="categoria">Categoría:</label>
            <select name="categoria" required>
                <option value="" disabled selected hidden>Seleccionar</option>
                @foreach ($categorias as $categoria)
                    <option value="{{ $categoria->id_categoria }}">{{ $categoria->nombre_categoria }}</option>
                @endforeach
            </select><br><br>
                
            <label for="precio_compra">Precio de Compra:</label>
            <input type="number" name="precio_compra" step="0.01" placeholder="Insertar precio de compra" required><br><br>
                
            <label for="precio_venta">Precio de Venta:</label>
            <input type="number" name="precio_venta" step="0.01" placeholder="Insertar precio de venta" required><br><br>
                
            <input type="hidden" name="cantidad_disponible" value="0">
                
            <label for="fecha_caducidad">Fecha de Caducidad:</label>
            <input type="date" name="fecha_caducidad"><br><br>
                
            <label for="imagen">Imagen:</label>
            <input type="file" name="imagen"><br><br>
                
            <input type="submit" value="Guardar"><br><br>
        </form>
    </div>
<img id="mostrarModalBtn" src="{{ asset('img/mas.png') }}" class="mas" alt="Mostrar Formulario" style="cursor: pointer;">
<script src="{{ asset('js/formulario.js') }}"></script>
<script src="{{ asset('js/validar.js') }}"></script>
