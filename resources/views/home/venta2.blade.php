@extends('layouts.plantilla2')

@section('title', 'Home')

@section('first_section', 'MANUAL')

@section('second_section', 'MANUAL')
    <br><br><br><br>
    <script src="{{ asset('js/modal_manual2.js') }}"></script>
    @include('tables.tbl_escanear2')
    @include('tables.tbl_modal_productos')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
@section('first_section_content')
    
@endsection

@section('second_section_content')

@endsection

@section('inicio_azul', 'fondo-azul')

