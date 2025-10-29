<div id="modalProducto2" class="modal-productos2">
        <span class="close-productos" id="cerrarModalProductos2">&times;</span>
            <h2>Nueva Marca</h2>
            <form action="{{ route('categorias.guardar') }}" method="POST" enctype="multipart/form-data" class="formularioP">
            @csrf

            <input type="hidden" name="tipo_formulario" value="marcas">

            <label for="nombre_producto">Nombre de la marca:</label>
            <input type="text" name="marca" placeholder="Insertar nombre" required><br><br>

            <label for="imagen">Imagen:</label>
            <input type="file" name="imagen_marca"><br><br>

            <input type="submit" value="Guardar"><br><br>
        </form>
    </div>
<img id="mostrarModalBtn2" src="{{ asset('img/mas.png') }}" class="mas" alt="Mostrar Formulario" style="cursor: pointer;">
<script src="{{ asset('js/formulario_marcas.js') }}"></script>
<script src="{{ asset('js/validar.js') }}"></script>
