<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\PromptController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;

//public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

//reset and forgot
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);

//Protected routes
Route::middleware('auth:sanctum')->group(function (){
    //ambil data login user
    Route::get('/user', function (Request $request){
        return response()->json([
            'status' => 'success',
            'data' => $request->user()
        ]);
    });

    //logout
    Route::post('/logout', [AuthController::class, 'logout']);

    //profile
    Route::put('/profile', [ProfileController::class, 'updateProfile']);
    Route::put('/profile/password', [ProfileController::class, 'updatePassword']);

    //CRUD
    Route::apiResource('prompts', PromptController::class);

    //togglefav
    Route::patch('/prompts/{id}/toggleFavorite', [PromptController::class, 'toggleFavorite']);
    
    //record usage
    Route::post('/prompts/{id}/use', [PromptController::class, 'recordUsage']);

});
