<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>Restablecer contraseña</title>
    <link rel="stylesheet" href="{{ asset('css/estilo_sesion.css') }}">
</head>
<body>
    <header>
        <h1>TIDY INVENTORY</h1>
    </header>

    <form action="{{ route('actualizar_contrasena') }}" method="POST">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <label for="clave">Nueva Contraseña:</label>
        <input type="password" id="clave" name="clave" required>
        <label for="clave_confirmation">Confirmar Contraseña:</label>
        <input type="password" id="clave_confirmation" name="clave_confirmation" required>
        <input type="submit" value="Actualizar Contraseña">
    </form>
    @include('alertas.alerta_productos')
</body>
</html>
