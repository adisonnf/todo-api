<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::group(["prefix"=>"todo"], function(){
    Route::get("/get/{id}", [TodoController::class, "get"]);
    Route::get("/gets", [TodoController::class, "gets"]);
    Route::post("/store", [TodoController::class, "store"]);
    Route::put("/update/{id}", [TodoController::class, "update"]);
    Route::delete("/delete/{id}", [TodoController::class, "delete"]);
});
