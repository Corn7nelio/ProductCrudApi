<?php

use App\Http\Controllers\ProduitController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::get("/",function(){
    return("Bienvenu dans apiCrudProduct");
});

Route::post('/ajouter', [ProduitController::class, 'createProduct']);
Route::get("/list", [ProduitController::class, 'listProduct']);
Route::delete("/delete/{id}", [ProduitController::class, 'deleteProduct']);
Route::put("/update/{id}", [ProduitController::class, 'updateProduct']);
