<?php

use App\Http\Controllers\UrlsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware(['web'])->group(function () {
    Route::get('/urls', [UrlsController::class, "showUrls"])->name('url.load');
    Route::post('/create_url', [UrlsController::class, "createShortCode"])->name('url.create');
});

Route::delete('/delete_url/{code}', [UrlsController::class, "deleteUrl"]);