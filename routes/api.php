<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApplicationController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/applications', [ApplicationController::class, 'index']);

Route::post('/applications', [ApplicationController::class, 'store']);
Route::post('/applications/procedure', [ApplicationController::class, 'storeViaProcedure']);