function abrirModalAgregarStock(idProducto) {
    
    document.getElementById('id_producto_cbFK_modal').value = idProducto;

    document.getElementById('mostrarIdProducto').textContent = idProducto;

    document.getElementById('agregarStockModal').style.display = 'block';
}

function cerrarModal() {
    document.getElementById('agregarStockModal').style.display = 'none';
}
