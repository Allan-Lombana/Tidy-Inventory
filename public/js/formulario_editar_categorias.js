document.addEventListener('DOMContentLoaded', function () {
    const imagenesEditar = document.querySelectorAll('.imagen-por');
    const modalEditar = document.getElementById('myModal');
    const form = document.querySelector('#myModal form');
    const urlBase = form.action;
    const cerrarBoton = document.querySelector('.cerrar_editar');

    imagenesEditar.forEach(function (imagenEditar) {
        imagenEditar.addEventListener('click', function () {
            const categoriaId = this.getAttribute('data-id');
            const nombre = this.getAttribute('data-nombre');



            document.getElementById('nombre_categoria').value = nombre;



            const form = document.querySelector('#myModal form');
            form.action = form.action.replace('__id_categoria__', categoriaId);


            modalEditar.style.display = 'block';
        });
    });

    cerrarBoton.addEventListener('click', function () {
        modalEditar.style.display = 'none';
        form.action = urlBase;
    });
});
