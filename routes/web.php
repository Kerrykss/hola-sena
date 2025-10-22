<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () { 
    $nombre = 'Kerry Herrera';
    return view('welcome', ['nombre' => $nombre]);
});
