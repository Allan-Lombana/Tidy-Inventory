@extends('layouts.plantilla')

@section('title', 'Home')

@section('first_section', 'ESCANEAR')

@section('second_section', 'MANUAL')

@section('first_section_content')
    <br><br><br><br><br><br><br><br>
    <a href="{{ route('vista_ventas') }}">
        <img src="{{ asset('img/barras.png') }}" alt="provisional">
    </a>
    <h1>NUEVA VENTA</h1>
@endsection

@section('second_section_content')
    <h1> </h1>
    <br><br><br><br><br><br><br>
    <a href="{{ route('vista_ventas_manual') }}">
        <img src="{{ asset('img/bolsa.png') }}" alt="provisional">
    </a>
    <h1>NUEVA VENTA</h1>
@endsection

@section('inicio_azul', 'fondo-azul')

