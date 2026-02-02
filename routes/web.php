<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SumaController;
use App\Http\Controllers\LibroController;
Route::get('/', function () {
    return view('welcome');
});
Route::get('/about', function () {
    return view('about');
});
Route::get('/suma', [SumaController::class, 'mesumas']);

Route::post('/suma', [SumaController::class, 'suma']);

Route::get('libros', [LibroController::class, 'index']);

