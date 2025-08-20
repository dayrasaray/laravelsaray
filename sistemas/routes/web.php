<?php

use Illuminate\Support\Facades\Route;
use PhpParser\Node\Stmt\Return_;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/producto', function () {
    //return view('almacen.producto',['nombre'=>'play station 7','marca'=>'sony']);
   // return view('almacen.producto')->with(['nombre'=>'lamborghini F300','marca'=>'lamborghini']);
   $nombre="impresora LX300";
   $marca="EPSON";
   
 return view( 'almacen.producto', compact('nombre','marca'));


});

Route::get('/basededatos', function(){
    Return env('DB_PASSWORD');
});

Route::get('/dd', function(){
    $nombre ="saray perez";
    dd($nombre);
});

Route::get('/condicional/{nota}', function($nota){
    return view('estructuras.condicional', compact('nota'));
});

Route::get('/switch/{numero}', function($numero){
    return view('estructuras.switch', compact('numero'));
});

Route::get('foreach', function(){
    $lista=["manzana","uva", "pera"];
    return view('estructuras.foreach', compact('lista'));
});

Route::get('while', function(){
    $numero=10;
    return view('estructuras.while', compact('numero'));
});

Route::get('categoria', function(){
    return view('categoria');
});

Route::get('contacto', function(){
    return view('contacto');
});

Route::get('/juegos', function () {
    return view('juegos');
});
