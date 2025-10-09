<?php

use App\Http\Controllers\AppController;
use App\Http\Controllers\SessionController;
use Illuminate\Foundation\Console\RouteCacheCommand;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\UrlsController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/m-app', [SessionController::class, 'sessionDrive'])->name('home');

Route::get('/{code}', [UrlsController::class, "redirectToOrig"]);


//------------ Testing and References

Route::get('/m-app/session', [SessionController::class, 'checkSession']);

Route::get('/m-app/45hysr', function () {
    return view('pages.reference');
});