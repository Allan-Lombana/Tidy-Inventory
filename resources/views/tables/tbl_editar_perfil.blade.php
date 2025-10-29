<body class="color_blanco">
<body class="color_blanco">
<a href="{{ route('vista_inicio') }}" class="regresar-btn2 regresar-productos">
    <img src="{{ asset('img/izquierda.png') }}" class="menu-img">
</a><br><br><br>
<a class="regresar_categorias" href="{{ route('vista_inicio') }}">Regresar</a>
<h1>Editar perfil</h1>
<div class="container">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('uptade_perfil', $usuario->id_usuario) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="nombre_usuario">Nombre de Usuario:</label>
            <input type="text" name="nombre_usuario" class="form-control" value="{{ $usuario->nombre_usuario }}" required>
        </div>

        <div class="form-group">
            <label for="correo">Correo Electrónico:</label>
            <input type="email" name="correo" class="form-control" value="{{ $usuario->correo }}" required>
        </div>

        <div class="form-group">
            <label for="clave">Contraseña Actual:</label>
            <input type="password" name="clave" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="nueva_clave">Nueva Contraseña (opcional):</label>
            <input type="password" name="nueva_clave" class="form-control">
        </div>

        <div class="form-group">
            <label for="nueva_clave_confirmation">Confirmar Nueva Contraseña:</label>
            <input type="password" name="nueva_clave_confirmation" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Actualizar Perfil</button>
    </form>
</div>
</body>