<div id="myModal2" class="modal">
    <div class="modal-content">
        <form id="editarProductoForm2" class="formulario-edicion2" action="{{ route('actualizar_categorias', ['id' => '__id_marca__']) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="tipo_formulario" value="marcas">

            <input type="hidden" name="id_marca" id="id_marca" value="">
            
            <span class="cerrar_editar2" onclick="cerrarModal()">&times;</span>
            
            <h2 class="titulo-editar">Editar Marca</h2>

            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre_marca" name="nombre_marca"><br><br>

            <label for="imagen_marca">Imagen:</label>
            <input type="file" id="imagen_marca" name="imagen_marca"><br><br>

            <input type="submit" value="Guardar">
        </form>
    </div>
</div>
