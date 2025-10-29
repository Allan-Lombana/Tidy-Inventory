@extends('layouts.plantilla2')

@section('title', 'Home')

@section('first_section', 'ESCANEAR')

@section('second_section', 'MANUAL')
    <br><br><br><br>
    <script src="{{ asset('js/quagga.min.js') }}"></script>
    <script src="{{ asset('js/modal_manual.js') }}"></script>
    @include('tables.tbl_escanear')
    @include('tables.tbl_modal_productos')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
@section('first_section_content')
    
@endsection

@section('second_section_content')

@endsection

@section('inicio_azul', 'fondo-azul')

