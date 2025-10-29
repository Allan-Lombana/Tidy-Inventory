<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>Inicio sesión</title>
    <link rel="stylesheet" href="{{ asset('css/estilo_sesion.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
</head>

<body>
    @include('alertas.alerta_productos')
    <header>
        <h1>TIDY INVENTORY</h1>
    </header>

    <form id="loginForm" action="{{ route('sesion_start') }}" method="POST">
        @csrf 
        <h2>Iniciar sesión</h2>
        <label for="username">Correo electrónico:</label>
        <input type="text" id="id_usuario" name="correo" required>

        <label for="password">Contraseña:</label>
        <input type="password" id="clave" name="clave" required>

        <input type="submit" value="Iniciar sesión">
        <br>
        <p>¿No tienes una cuenta? <a href="{{ route('registro') }}">Regístrate aquí</a></p>
        <p>¿Olvidaste tu contraseña? <a href="{{ route('recuperar_contrasena') }}">Ingresa aquí</a></p>
    </form>
</body>

</html>

