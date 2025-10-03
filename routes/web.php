<?php

use Illuminate\Foundation\Console\RouteCacheCommand;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UrlsController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/m-app', function () {
    return view('pages.home');
})->name('home');

Route::get('/{code}', [UrlsController::class, "redirectToOrig"]);














Route::get('/45hysr', function () {
    return view('pages.reference');
});
