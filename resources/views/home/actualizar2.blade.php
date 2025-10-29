@extends('layouts.plantilla')

@section('other_resources')
    <script src="{{ asset('js/formulario_editar_categorias.js') }}"></script>
    <script src="{{ asset('js/formulario_editar_marcas.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/validar.js') }}"></script>
@endsection

@section('title', 'Actualizar')

@section('first_section', 'CATEGORIAS')

@section('second_section', 'MARCAS')

@section('first_section_content')
    @include('tables.tbl_editar_categorias')
    @include('tables.tbl_formulario_editar_categorias')
    @include('tables.tbl_formulario_categorias')
    @include('alertas.alerta_productos')
@endsection

@section('second_section_content')
    @include('tables.tbl_editar_marcas')
    @include('tables.tbl_formulario_editar_marcas')
    @include('tables.tbl_formulario_marcas')
    @include('alertas.alerta_productos')
@endsection

@section('actualizar_azul', 'fondo-azul')

