<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/calculoimc', [Controller::class, 'form']);
Route::post('/calculoimc/resultado', [Controller::class, 'salvar']);

