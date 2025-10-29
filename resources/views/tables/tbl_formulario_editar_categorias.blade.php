<div id="myModal" class="modal">
    <div class="modal-content">
        <form id="editarProductoForm" class="formulario-edicion2" action="{{ route('actualizar_categorias', ['id' => '__id_categoria__']) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="tipo_formulario" value="categorias">

            <input type="hidden" name="id_categoria" id="id_categoria" value="">
            
            <span class="cerrar_editar" onclick="cerrarModal()">&times;</span>

            <h2 class="titulo-editar">Editar Categoría</h2>

            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre_categoria" name="nombre_categoria"><br><br>

            <label for="imagen_categoria">Imagen:</label>
            <input type="file" id="imagen_categoria" name="imagen_categoria"><br><br>

            <input type="submit" value="Guardar">
        </form>
    </div>
</div>
