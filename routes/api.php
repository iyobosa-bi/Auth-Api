<?php

use App\Http\Controllers\AuthenticableController;
use Illuminate\Support\Facades\Route;

// Route::get('/test', function () {
//     return response()->json(['message' => 'API route working']);
// });


Route::prefix('auth')->group(function(){
  Route::post('register',[AuthenticableController::class,'RegisterUser']);
  Route::post('login',[AuthenticableController::class,'login']);
  Route::post('logout',[AuthenticableController::class,'logout'])->middleware('auth:sanctum');
});
