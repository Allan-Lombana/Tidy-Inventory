<body class="escanear-color">
    <br>
    <h1>Códigos de Barras</h1>
    <div id="interactive" class="camera-container"></div>

    <div id="resultado">Esperando código de barras...</div>

    <div id="productos-detectados"></div>
    <br>
    <button id="guardar-venta" class="boton-guardar-venta">Guardar Venta</button>

    <script>
        // Configuración de QuaggaJS
        Quagga.init({
            inputStream: {
                name: "Live",
                type: "LiveStream",
                target: document.querySelector('#interactive'),
                constraints: {
                    facingMode: "environment" 
                }
            },
            decoder: {
                readers: ["ean_reader"] 
            }
        }, function (err) {
            if (err) {
                console.error("Error al iniciar Quagga: ", err);
                return;
            }
            console.log("Quagga iniciado correctamente.");
            Quagga.start();
        });

        var productos = @json($productos);

        var codigoToProductoMap = {};
        productos.forEach(function (producto) {
            codigoToProductoMap[producto.codigo_barras] = producto;
        });

        var codigosEscaneados = new Set();

        Quagga.onDetected(function (result) {
            var code = result.codeResult.code;
            console.log("Código de barras detectado: ", code);

            var resultadoDiv = document.getElementById('resultado');
            var productosDetectadosDiv = document.getElementById('productos-detectados');

            if (codigoToProductoMap.hasOwnProperty(code)) {
                var producto = codigoToProductoMap[code];

                if (codigosEscaneados.has(code)) {
                    resultadoDiv.innerHTML = "Código de barras ya escaneado: " + code;
                    return;
                }

                codigosEscaneados.add(code);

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
                                                <img src="{{ asset('img/borrar.png') }}" alt="Eliminar" class="imagen-por" onclick="removeProduct('${producto.id_producto_cb}', '${code}')">
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                `;

                productosDetectadosDiv.appendChild(formDiv);
            } else {

                resultadoDiv.innerHTML = "Código de barras no válido: " + code;
            }
        });

        function changeQuantity(productId, delta) {
            var input = document.getElementById(`cantidad-${productId}`);
            var currentValue = parseInt(input.value) || 1; 
            var producto = productos.find(p => p.id_producto_cb == productId);
            var cantidadDisponible = producto ? producto.cantidad_disponible : 0; 

            var newValue = currentValue + delta;

            if (newValue < 1) {
                newValue = 1;
            } else if (newValue > cantidadDisponible) {
                newValue = cantidadDisponible; 
            }

            input.value = newValue;
        }


        function removeProduct(productId, code) {

            var productElement = document.getElementById(`producto-${productId}`);
            if (productElement) {
                productElement.remove();
            }

            codigosEscaneados.delete(code);
        }

        document.getElementById('guardar-venta').addEventListener('click', function () {
            var productosVendidos = [];
            var totalVenta = 0;

            codigosEscaneados.forEach(function (code) {
                var producto = codigoToProductoMap[code];
                var cantidadVendida = document.getElementById(`cantidad-${producto.id_producto_cb}`);
                if (cantidadVendida) {
                    cantidadVendida = cantidadVendida.value;
                    var subtotal = producto.precio_venta * cantidadVendida;
                    totalVenta += subtotal;

                    productosVendidos.push({
                        id_producto_cb: producto.id_producto_cb,
                        cantidad_vendida: cantidadVendida
                    });
                }
            });

            fetch('{{ route('guardar_ventas') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ productos: productosVendidos, total_venta: totalVenta })
            }).then(response => response.json()).then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Éxito',
                        text: `Venta guardada con éxito. Total de la venta: ${totalVenta} COP`,
                    });

                    document.getElementById('productos-detectados').innerHTML = '';
                    document.getElementById('resultado').innerHTML = 'Esperando código de barras...';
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
