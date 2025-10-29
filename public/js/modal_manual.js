document.addEventListener('DOMContentLoaded', function() {
    var modal = document.querySelector(".modal-custom");
    var btn = document.getElementById("mostrarModalBtn");
    var span = document.getElementsByClassName("close-small")[0];
    var productosDetectadosDiv = document.getElementById('productos-detectados');

    btn.onclick = function() {
        modal.style.display = "block";
    }

    span.onclick = function() {
        modal.style.display = "none";
    }

    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }

    

    document.querySelectorAll('#lista-productos li').forEach(function(item) {
        item.addEventListener('click', function() {
            var productId = this.getAttribute('data-producto-id');
            var producto = productos.find(p => p.id_producto_cb == productId);

            if (codigosEscaneados.has(producto.codigo_barras)) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Producto ya agregado',
                    text: 'Este producto ya ha sido agregado.',
                });
                return;
            }if (codigosEscaneados.has(producto.codigo_barras)) {
                alert('Este producto ya ha sido agregado.');
                return;
            }

            codigosEscaneados.add(producto.codigo_barras);

            var formDiv = document.createElement('div');
            formDiv.className = 'producto-form';
            formDiv.id = `producto-${producto.id_producto_cb}`;
            formDiv.innerHTML = `<br><br>
                <table class="inventario-tabla">
                    <thead></thead>
                    <tbody>
                        <tr>
                            <td class="imagen-tabla">
                                <img src="data:image/jpeg;base64,${producto.imagen}" alt="${producto.nombre_producto}" class="imagen-pp">
                            </td>
                            <td class="detalles-p">
                                <table class="detalles-tabla">
                                    <tr><td class="info">${producto.nombre_producto}</td></tr>
                                    <tr><td class="info">Precio: ${producto.precio_venta} COP</td></tr>
                                    <tr><td class="info">Cantidad disponible: ${producto.cantidad_disponible}</td></tr>
                                    <tr>
                                        <td class="info">
                                            <div class="cantidad-selector">
                                                <label>Cantidad:</label>
                                                <div class="quantity-selector">
                                                    <button class="quantity-button" onclick="changeQuantity('${producto.id_producto_cb}', -1)">-</button>
                                                    <input type="number" id="cantidad-${producto.id_producto_cb}" name="cantidad_vendida_${producto.id_producto_cb}" min="1" value="1" readonly>
                                                    <button class="quantity-button" onclick="changeQuantity('${producto.id_producto_cb}', 1)">+</button>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="info">
                                            <img src="${eliminarImgUrl}" alt="Eliminar" class="imagen-por" onclick="removeProduct('${producto.id_producto_cb}', '${producto.codigo_barras}')">
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </tbody>
                </table>
            `;

            productosDetectadosDiv.appendChild(formDiv);

            modal.style.display = "none";
        });
    });
});