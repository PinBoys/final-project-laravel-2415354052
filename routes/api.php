<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ServiceController;

// Route untuk CRUD standar (index, store, show, update, destroy)
Route::apiResource("services", ServiceController::class);

// Route khusus untuk fitur Activate & Deactivate
Route::patch("services/{service}/activate", [ServiceController::class, "activate"]);
Route::patch("services/{service}/deactivate", [ServiceController::class, "deactivate"]);