<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\studenController;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::get('/students' , [studenController::class, 'index']);


Route::get('/students/{id}' , [studenController::class, 'show']);


Route::post('/students' , [studenController::class, 'crear']);

Route::put('/students/{id}' , [studenController::class, 'update']);

Route::patch('/students/{id}' , [studenController::class, 'updatePartial']);

Route::delete('/students/{id}' , [studenController::class, 'destroy']);


