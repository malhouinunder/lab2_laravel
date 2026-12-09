<?php

use App\Http\Controllers\EventController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('hello', function () {
    return view('hello', ['title' => 'Hello World!']);
});

Route::get('/error', function () {
    return view('error', ['message' => session('message')]);
});

Route::get('/login', [LoginController::class, 'login'])->name('login');

Route::get('/logout', [LoginController::class, 'logout']);

Route::post('/auth', [LoginController::class, 'authenticate']);

Route::get('/events', [EventController::class, 'index'])->name('events');

Route::get('/event/create', [EventController::class, 'create'])->middleware('auth');

Route::get('/event/edit/{id}', [EventController::class, 'edit'])->middleware('auth');

Route::post('/event/update/{id}', [EventController::class, 'update'])->middleware('auth');

Route::get('/event/destroy/{id}', [EventController::class, 'destroy'])->middleware('auth');

Route::get('/event/{id}', [EventController::class, 'show']);

Route::post('/event', [EventController::class, 'store']);

Route::get('/locations', [LocationController::class, 'index']);

Route::get('/location/{id}', [LocationController::class, 'show']);

Route::get('/user/{id}', [UserController::class, 'show']);
