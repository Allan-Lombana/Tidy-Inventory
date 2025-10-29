@extends('layouts.plantilla')

@section('title', 'Estadisticas')

@section('other_resources')
    <script src="{{ asset('js/modal_lista.js') }}"></script>
@endsection

@section('first_section', 'GENERAL')

@section('second_section', 'TODO EL TIEMPO')

@section('first_section_content')
    @include('tables.tbl_registros')
@endsection

@section('second_section_content')
    @include('tables.tbl_registros2')
    @include('tables.tbl_modal_lista')
@endsection

@section('estadisticas_azul', 'fondo-azul')

