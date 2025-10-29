@extends('layouts.plantilla2')

@section('title', 'Actualizar')

@section('first_section', 'VENTA')

@section('second_section', 'Venta')
    <br><br><br><br><br>
    <script src="{{ asset('js/modal_detalles_venta.js') }}"></script>
    @include('tables.tbl_detalles')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    @include('alertas.alerta_productos')
@section('first_section_content')
    
@endsection

@section('second_section_content')

@endsection

@section('actualizar_azul', 'fondo-azul')

