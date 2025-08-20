@extends('app')
@section('title','Sistema-Contacto')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/contactos.css') }}">
@endpush

@section('titulo')
    <h1>bienvenidos al mi pagina contactos</h1>
    @endsection

@section('contenido')
    <h2>Contacto</h2>
    <p>este es el contenido del contacto</p>

@endsection