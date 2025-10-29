@extends('layouts.plantilla')

@section('other_resources')
    <script src="{{ asset('js/formulario_editar.js') }}"></script>
    <script src="{{ asset('js/modal_stock.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
@endsection

@section('title', 'Actualizar')

@section('first_section', 'INVENTARIO')

@section('second_section', 'VENTAS')

@section('first_section_content')
    @include('tables.tbl_editar')
    @include('tables.tbl_modal_stock')
    @include('tables.tbl_formulario_editar')
    @include('tables.tbl_formulario')
    @include('alertas.alerta_productos')
@endsection

@section('second_section_content')
    @include('tables.tbl_ventas')
@endsection

@section('actualizar_azul', 'fondo-azul')

