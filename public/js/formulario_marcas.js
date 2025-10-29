const mostrarModalBtn2 = document.getElementById('mostrarModalBtn2');
const modalProducto2 = document.getElementById('modalProducto2');
const cerrarModalProductos2 = document.getElementById('cerrarModalProductos2');

mostrarModalBtn2.addEventListener('click', () => {
    modalProducto2.style.display = 'block';
});

cerrarModalProductos2.addEventListener('click', () => {
    modalProducto2.style.display = 'none';
});