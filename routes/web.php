<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/directory', function () {
    return view('directory');
});

Route::get('/courses', function () {
    return view('courses');
});

Route::get('/admissions', function () {
    return view('admissions');
});

Route::get('/social', function () {
    return view('social');
});