<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $name = "Emanuele";
    return view('homepage', ["name" => $name]);
});

Route::get('/pagina1', function () {
    $name = "Emanuele";

    return view('pagina1' , ["name" => $name]);
});

Route::get('/pagina2', function () {
    $name = "Emanuele";

    return view('pagina2' , ["name" => $name]);
});
