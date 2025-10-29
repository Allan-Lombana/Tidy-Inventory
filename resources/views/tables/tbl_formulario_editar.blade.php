<div id="myModal" class="modal">
    <div class="modal-content">
        <form id="editarProductoForm" class="formulario-edicion" action="{{ route('actualizar', ['producto' => '__producto_id__']) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="producto_id" id="producto_id" value="">

            <span class="cerrar_editar" onclick="cerrarModal()">&times;</span>

            <h2 class="titulo-editar">Editar Producto</h2>

            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre"><br>

            <label for="marca">Marca:</label>
            <select name="marca" id="marca" required>
                <option value="" disabled selected hidden>Seleccionar</option>
                @foreach ($marcas as $marca)
                    <option value="{{ $marca->id_marca }}">{{ $marca->nombre_marca }}</option>
                @endforeach
            </select><br><br>

            <label for="categoria">Categoría:</label>
            <select name="categoria" id="categoria" required>
                <option value="" disabled selected hidden>Seleccionar</option>
                @foreach ($categorias as $categoria)
                    <option value="{{ $categoria->id_categoria }}">{{ $categoria->nombre_categoria }}</option>
                @endforeach
            </select><br><br>

            <label for="precio_compra">Precio de Compra:</label>
            <input type="number" id="precio_compra" name="precio_compra"><br>

            <label for="precio_venta">Precio de Venta:</label>
            <input type="number" id="precio_venta" name="precio_venta"><br>

            <label for="cantidad_disponible">Cantidad Disponible:</label>
            <input type="number" id="cantidad_disponible" name="cantidad_disponible"><br>

            <label for="fecha_caducidad">Fecha de Caducidad:</label>
            <input type="date" id="fecha_caducidad" name="fecha_caducidad"><br>

            <label for="imagen">Imagen:</label>
            <input type="file" id="imagen" name="imagen"><br><br>

            <input type="submit" value="Guardar">
        </form>
    </div>
</div>
