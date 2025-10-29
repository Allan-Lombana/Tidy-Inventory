@if (session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: '¡Éxito!',
            text: '{{ session('success') }}',
            showConfirmButton: false,
            timer: 1500
        });
    </script>
@endif

@if (session('success2'))
    <script>
        Swal.fire({
            icon: 'success',
            title: '¡Éxito!',
            text: '{{ session('success2') }}',
            showConfirmButton: false,
            timer: 1500
        });
    </script>
@endif

@if (session('success3'))
    <script>
        Swal.fire({
            icon: 'success',
            title: '¡Éxito!',
            text: '{{ session('success3') }}',
            showConfirmButton: false,
            timer: 1500
        });
    </script>
@endif

@if (session('success4'))
    <script>
        Swal.fire({
            icon: 'success',
            title: '¡Éxito!',
            text: '{{ session('success4') }}',
            showConfirmButton: false,
            timer: 1500
        });
    </script>
@endif

@if (session('success5'))
    <script>
        Swal.fire({
            icon: 'success',
            title: '¡Éxito!',
            text: '{{ session('success5') }}',
            showConfirmButton: false,
            timer: 1500
        });
    </script>
@endif

@if (session('success6'))
    <script>
        Swal.fire({
            icon: 'success',
            title: '¡Éxito!',
            text: '{{ session('success6') }}',
            showConfirmButton: false,
            timer: 1500
        });
    </script>
@endif

@if (session('success7'))
    <script>
        Swal.fire({
            icon: 'success',
            title: '¡Éxito!',
            text: '{{ session('success7') }}',
            showConfirmButton: false,
            timer: 1500
        });
    </script>
@endif

@if (session('success8'))
    <script>
        Swal.fire({
            icon: 'success',
            title: '¡Éxito!',
            text: '{{ session('success8') }}',
            showConfirmButton: false,
            timer: 1500
        });
    </script>
@endif

@if (session('error1'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: '{{ session('error1') }}',
            showConfirmButton: false,
            timer: 1500
        });
    </script>
@endif

@if (session('error2'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: '{{ session('error2') }}',
            showConfirmButton: false,
            timer: 1500
        });
    </script>
@endif

@if (session('error3'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: '{{ session('error3') }}',
            showConfirmButton: false,
            timer: 1500
        });
    </script>
@endif

@if (session('error_token'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: '{{ session('error_token') }}',
            showConfirmButton: false,
            timer: 1500
        });
    </script>
@endif

@if (session('error_usuario'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: '{{ session('error_usuario') }}',
            showConfirmButton: false,
            timer: 1500
        });
    </script>
@endif

@if (session('alerta'))
    <script>
        Swal.fire({
            icon: 'success',
            title: '¡Éxito!',
            text: '{{ session('alerta') }}',
            showConfirmButton: false,
            timer: 1500
        });
    </script>
@endif

@if (session('alerta2'))
    <script>
        Swal.fire({
            icon: 'success',
            title: '¡Éxito!',
            text: '{{ session('alerta2') }}',
            showConfirmButton: false,
            timer: 1500
        });
    </script>
@endif

@if (session('alerta3'))
    <script>
        Swal.fire({
            icon: 'success',
            title: '¡Éxito!',
            text: '{{ session('alerta3') }}',
            showConfirmButton: false,
            timer: 1500
        });
    </script>
@endif

@if(session('great'))
    <script>
        Swal.fire({
            icon: 'success',
            title: '¡Éxito!',
            text: '{{ session('great') }}',
            showConfirmButton: false,
            timer: 1500
        });
    </script>
@endif

<script>
    function eliminarProducto(tipo, id, event) {
        event.preventDefault();  

        Swal.fire({
            title: '¿Estás seguro?',
            text: `¿Estás seguro de que deseas desactivar esta ${tipo}?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí, desactivar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                const formId = `form-eliminar-${id}`;
                const form = document.getElementById(formId);
                
                if (form) {
                    form.submit();  
                }
            }
        });
    }
</script>

<script>
function eliminarRecurso(id, tipo, event) {
    event.preventDefault(); 

    Swal.fire({
        title: '¿Estás seguro?',
        text: `¿Estás seguro de que deseas eliminar este registro? Se eliminarán los movimientos de ventas relacionados al registro por eliminar`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            let formId = tipo === 'venta' ? `form-eliminar-venta-${id}` : `form-eliminar-${id}`;
            let form = document.getElementById(formId);

            if (form) {
                form.submit(); 
            }
        }
    });
}
</script>

<script>
    function eliminarDetalle(id, event) {
    event.preventDefault();

    Swal.fire({
        title: '¿Estás seguro?',
        text: "Esta acción eliminará el detalle de la venta.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#007bff',
        cancelButtonColor: '#333333',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('form-eliminar-detalle-' + id).submit();
        }
    });
}
</script>

<script>
        document.getElementById('registroForm').addEventListener('submit', function(event) {
            var password = document.getElementById('clave').value;
            var confirmPassword = document.getElementById('clave_confirmation').value;

            if (password !== confirmPassword) {
                event.preventDefault();  
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Las contraseñas no coinciden. Por favor, verifica los campos.',
                });
            }
        });
</script>

@if ($errors->any())
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Error de validación',
                html: `
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                `
            });
        </script>
    @endif