document.addEventListener('DOMContentLoaded', function () {
    const imagenesEditar = document.querySelectorAll('.imagen-por');
    const modalEditar = document.getElementById('myModal');
    const form = document.querySelector('#myModal form');
    const urlBase = form.action;
    const cerrarBoton = document.querySelector('.cerrar_editar');

    imagenesEditar.forEach(function (imagenEditar) {
        imagenEditar.addEventListener('click', function () {
            const productoId = this.getAttribute('data-id');
            const nombre = this.getAttribute('data-nombre');
            const marca = this.getAttribute('data-marca');
            const categoria = this.getAttribute('data-categoria');
            const precioCompra = this.getAttribute('data-precio-compra');
            const precioVenta = this.getAttribute('data-precio-venta');
            const cantidadDisponible = this.getAttribute('data-cantidad-disponible');
            const fechaCaducidad = this.getAttribute('data-fecha-caducidad');



            document.getElementById('nombre').value = nombre;
            document.getElementById('marca').value = marca;
            document.getElementById('categoria').value = categoria;
            document.getElementById('precio_compra').value = precioCompra;
            document.getElementById('precio_venta').value = precioVenta;
            document.getElementById('cantidad_disponible').value = cantidadDisponible;
            document.getElementById('fecha_caducidad').value = fechaCaducidad;


            const form = document.querySelector('#myModal form');
            form.action = form.action.replace('__producto_id__', productoId);


            modalEditar.style.display = 'block';
        });
    });

    cerrarBoton.addEventListener('click', function () {
        modalEditar.style.display = 'none';
        form.action = urlBase; 
    });
});
