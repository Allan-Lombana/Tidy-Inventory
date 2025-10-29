function cambiarCategoria(categoria, nombre_categoria) {
    document.getElementById('categoriaSeleccionada').value = categoria;
    document.getElementById('nombreSeleccionada').value = nombre_categoria;
    mostrarProductos();
}

function mostrarProductos() {
    var nombreCategoria = document.getElementById('categoriaSeleccionada').value;
    document.getElementById('nombreCategoria').innerHTML = nombreCategoria;
    var nombreC = document.getElementById('nombreSeleccionada').value;
    document.getElementById('nombreC').innerHTML = nombreC;
    
    document.getElementById('tablaCategorias').style.display = 'none';
    document.getElementById('tablaProductos').style.display = 'block';

    var productos = document.querySelectorAll('.producto');
    productos.forEach(function(producto) {
        if (producto.getAttribute('data-categoria') === nombreCategoria) {
            producto.style.display = 'table-row';
        } else {
            producto.style.display = 'none';
        }
    });

    var btnRegresarProductos = document.querySelector(".regresar-productos");
    btnRegresarProductos.style.display = "block";
}

function regresarCategorias() {
    document.getElementById('tablaCategorias').style.display = 'block';
    document.getElementById('tablaProductos').style.display = 'none';

    var productos = document.querySelectorAll('.producto');
    productos.forEach(function(producto) {
        producto.style.display = 'table-row'; 
    });
}

document.addEventListener("DOMContentLoaded", function() {
    var btnRegresarProductos = document.querySelector(".regresar-productos");
    btnRegresarProductos.style.display = "none";
});

