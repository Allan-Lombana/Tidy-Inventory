document.addEventListener('DOMContentLoaded', function () {
    const imagenesEditar2 = document.querySelectorAll('.imagen-por2');
    const modalEditar2 = document.getElementById('myModal2');
    const form2 = document.querySelector('#myModal2 form');
    const urlBase2 = form2.action;
    const cerrarBoton2 = document.querySelector('.cerrar_editar2');

    imagenesEditar2.forEach(function (imagenEditar2) {
        imagenEditar2.addEventListener('click', function () {
            const categoriaId2 = this.getAttribute('data-id2');
            const nombre2 = this.getAttribute('data-nombre2');



            document.getElementById('nombre_marca').value = nombre2;



            const form2 = document.querySelector('#myModal2 form');
            form2.action = form2.action.replace('__id_marca__', categoriaId2);


            modalEditar2.style.display = 'block';
        });
    });

    cerrarBoton2.addEventListener('click', function () {
        modalEditar2.style.display = 'none';
        form2.action = urlBase2;
    });
});
