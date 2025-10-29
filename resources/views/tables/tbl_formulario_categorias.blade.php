<div id="modalProductos" class="modal-productos2">
        <span class="close-productos" id="cerrarModalProductos">&times;</span>
            <h2>Nueva Categoría</h2>
            <form action="{{ route('categorias.guardar') }}" method="POST" enctype="multipart/form-data" class="formularioP">
            @csrf

            <input type="hidden" name="tipo_formulario" value="categorias">

            <label for="nombre_producto">Nombre de la categoría:</label>
            <input type="text" name="categoria" placeholder="Insertar nombre" required><br><br>

            <label for="imagen">Imagen:</label>
            <input type="file" name="imagen_categoria"><br><br>

            <input type="submit" value="Guardar"><br><br>
        </form>
    </div>
<img id="mostrarModalBtn" src="{{ asset('img/mas.png') }}" class="mas" alt="Mostrar Formulario" style="cursor: pointer;">
<script src="{{ asset('js/formulario.js') }}"></script>
<script src="{{ asset('js/validar.js') }}"></script>
