<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>Recuperar contraseña</title>
    <link rel="stylesheet" href="{{ asset('css/estilo_sesion.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
</head>
<body>
  
    <header>
        <h1>TIDY INVENTORY</h1>
    </header>
    <form action="{{ route('enviar_enlace_recuperacion') }}" method="POST">
        @csrf
        <h2>Recuperar Contraseña</h2>
        <label for="correo">Correo electrónico:</label>
        <input type="email" id="correo" name="correo" required><br>
        <input type="submit" value="Enviar enlace de recuperación">
        <p>Inicia sesión <a href="{{ route('login') }}">Aquí</a></p>
    </form>
    @include('alertas.alerta_productos')
</body>
</html>