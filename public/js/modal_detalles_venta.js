function abrirModal(element) {

    const idDetallesVenta = element.getAttribute('data-id');
    const cantidadVendida = element.getAttribute('data-cantidad');

    const form = document.getElementById('formEditarVenta');
    const actionUrl = "{{ route('actualizar_venta', ['id_detalles_venta' => ':id']) }}".replace(':id', idDetallesVenta);
    form.action = actionUrl; 

    document.getElementById('id_detalles_venta_modal').value = idDetallesVenta;

    document.getElementById('cantidad_vendida_modal').value = cantidadVendida;

    document.getElementById('detalleVentaIdModal').textContent = idDetallesVenta;

    document.getElementById('editarModal').style.display = 'block';
}

function cerrarModal() {
    document.getElementById('editarModal').style.display = 'none';
}
