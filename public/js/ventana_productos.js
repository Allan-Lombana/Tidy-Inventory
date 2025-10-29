function abrirModal(idProducto, nombreProducto, nombre_marca, nombre_categoria, precioCompra, precioVenta, cantidadDisponible, fechaRegistro, fechaCaducidad) {
    var modal = document.getElementById("productoModal");
    modal.style.display = "block";

    var detallesProducto = document.getElementById("detallesProducto");
    detallesProducto.innerHTML = `
        <h2>${nombreProducto}</h2>
        <p>Código de barras: ${idProducto}</p>
        <p>Marca: ${nombre_marca}</p>
        <p>Categoría: ${nombre_categoria}</p>
        <p>Precio de compra: ${precioCompra} COP</p>
        <p>Precio de venta: ${precioVenta} COP</p>
        <p>Cantidad disponible: ${cantidadDisponible}</p>
        <p>Fecha caducidad: ${fechaCaducidad}</p>
    `;
}

function cerrarModal() {
    var modal = document.getElementById("productoModal");
    modal.style.display = "none";
}