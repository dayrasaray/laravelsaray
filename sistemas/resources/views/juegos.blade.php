@extends('app')

@section('title', 'Sistema - Juegos')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/juegos.css') }}">
@endpush

@section('titulo')
    <h1>bienvenidos al mi pagina juegos</h1>
    @endsection

@section('contenido')
    <h2>Juegos</h2>
    <p>Este es el contenido de la página de juegos.</p>
@endsection

@push('scripts')
    <script src="{{ asset('js/mantenimiento.js') }}"></script>
@endpush
