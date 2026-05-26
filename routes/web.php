<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('app'));
Route::get('/books', fn () => view('app'));
Route::get('/readers', fn () => view('app'));
Route::get('/borrowings', fn () => view('app'));
Route::get('/logs', fn () => view('app'));
