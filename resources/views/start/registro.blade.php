<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>Registro usuario</title>
    <link rel="stylesheet" href="{{ asset('css/estilo_sesion.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> 
    <script src="{{ asset('js/validar.js') }}"></script>
</head>

<body>
    @include('alertas.alerta_productos')
    <header>
        <h1>TIDY INVENTORY</h1>
    </header>

    <form id="registroForm" action="{{ route('guardar_registro') }}" method="POST">
        @csrf 
        <h2>Registro de usuario</h2>
        <label for="username">Número de documento:</label>
        <input type="number" id="id_usuario" name="id_usuario" required>

        <label for="id">Nombre de usuario:</label>
        <input type="text" id="nombre_usuario" name="nombre_usuario" required>

        <label for="id">Correo electrónico:</label>
        <input type="text" id="correo" name="correo" required>

        <label for="password">Contraseña:</label>
        <input type="password" id="clave" name="clave" required>

        <label for="clave_confirmation">Confirmar contraseña:</label>
        <input type="password" id="clave_confirmation" name="clave_confirmation" required>

        <input type="submit" value="Guardar">

        <br>
        <p>Inicia sesión <a href="{{ route('login') }}">Aquí</a></p>
        @include('alertas.alerta_productos')
        <script src="{{ asset('js/validar.js') }}"></script>
    </form>
</body>

</html>
