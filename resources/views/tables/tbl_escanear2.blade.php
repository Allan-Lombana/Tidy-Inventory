<body class="escanear-color">
    <br>
    <h1>Venta</h1>

    <div id="productos-detectados"></div>
    <br>

    <button id="guardar-venta" class="boton-guardar-venta">Guardar Venta</button>

    <script>
        var productos = @json($productos);

        var codigosEscaneados = new Set();

        function changeQuantity(productId, change) {
            var cantidadInput = document.getElementById(`cantidad-${productId}`);
            var cantidadActual = parseInt(cantidadInput.value);
            var producto = productos.find(p => p.id_producto_cb == productId);
            var cantidadDisponible = producto ? producto.cantidad_disponible : 0;  

            var nuevaCantidad = cantidadActual + change;

            if (nuevaCantidad < 1) {
                nuevaCantidad = 1;
            }

            if (nuevaCantidad > cantidadDisponible) {
                nuevaCantidad = cantidadDisponible;
            }

            cantidadInput.value = nuevaCantidad;
        }


        function removeProduct(productId) {

            var productElement = document.getElementById(`producto-${productId}`);
            if (productElement) {
                productElement.remove();
            }

            var producto = productos.find(p => p.id_producto_cb == productId);
            if (producto) {
                codigosEscaneados.delete(producto.codigo_barras);
            }
        }

        document.getElementById('guardar-venta').addEventListener('click', function() {
            var productosVendidos = [];
            codigosEscaneados.forEach(function(code) {
                var producto = productos.find(p => p.codigo_barras === code);
                var cantidadVendida = document.getElementById(`cantidad-${producto.id_producto_cb}`).value;
                productosVendidos.push({
                    id_producto_cb: producto.id_producto_cb,
                    cantidad_vendida: cantidadVendida
                });
            });

            fetch('{{ route('guardar_ventas_manual') }}', { 
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ productos: productosVendidos })
            }).then(response => response.json()).then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Éxito',
                        text: `Venta guardada con éxito, el total de la venta es: ${data.total_venta} COP`,
                    });

                    document.getElementById('productos-detectados').innerHTML = '';  
                    codigosEscaneados.clear();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Error al guardar la venta, no se ha seleccionado ningún producto',
                    });
                }
            }).catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error al guardar la venta',
                });
            });
        });

    </script>
</body>
