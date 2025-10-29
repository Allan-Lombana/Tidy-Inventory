@extends('layouts.plantilla2')

@section('title', 'Contáctanos')

@section('first_section', 'Contáctanos') 

@section('modal_producto')
    <body class="color_blanco">
    <a href="{{ route('vista_inicio') }}" class="regresar-btn2 regresar-productos">
    <img src="{{ asset('img/izquierda.png') }}" class="menu-img">
    </a><br><br><br>
    <a class="regresar_categorias" href="{{ route('vista_inicio') }}">Regresar</a>
    <br><br><br><br><br><br>
    <h2>¿Alguna duda?</h2>
    <h3>Información de Contacto</h3>
    <p><strong>Teléfono:</strong> (123) 456-7890</p>
    <p><strong>Email:</strong> allanFvb333@gmail.com</p>
    <p><strong>Dirección:</strong> Calle Ficticia 123, Ciudad, País</p>
    <br>
    <h3>¡¡Siguenos en nuestras redes sociales!!</h3><br>
    <div class="redes-sociales">
    <a href="https://www.facebook.com" target="_blank">
        <img src="{{ asset('img/redes-sociales/facebook.png') }}" alt="Facebook" class="icono">
    </a>
    <a href="https://www.twitter.com" target="_blank">
        <img src="{{ asset('img/redes-sociales/twitter.png') }}" alt="Twitter" class="icono">
    </a>
    <a href="https://www.instagram.com" target="_blank">
        <img src="{{ asset('img/redes-sociales/instagram.png') }}" alt="Instagram" class="icono">
    </a>
    <a href="https://www.linkedin.com" target="_blank">
        <img src="{{ asset('img/redes-sociales/linkedin.png') }}" alt="LinkedIn" class="icono">
    </a>
</div>
    </body>

@endsection

@section('second_section_content', '')
