<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
Route::get('/search', function () {
    return view('recherche');
});
Route::get('/info', function () {
    return view('info');
});
Route::get('/index', function () {
    return view('index');
});
Route::post('/', [App\Http\Controllers\EtudiantController::class, 'createEtudiant'])->name('create');
Route::get('/', [App\Http\Controllers\EtudiantController::class, 'MyOption']);
// Route::get('/search', [App\Http\Controllers\EtudiantController::class, 'MyOption1']);
Route::get('/search', [App\Http\Controllers\EtudiantController::class, 'read']);
Route::get('index', [App\Http\Controllers\EtudiantController::class, 'read1']);
Route::post('/search', [App\Http\Controllers\EtudiantController::class, 'search']);
Route::post('index', [App\Http\Controllers\EtudiantController::class, 'search1']);
