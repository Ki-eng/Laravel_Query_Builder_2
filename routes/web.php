<?php
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});
Route::get('/union', [StudentController::class, 'unionData']);

Route::get('/data',[StudentController::class, 'showStudents']);

Route::get('/when', [StudentController::class, 'whenData']);


Route::get('/chunk', [StudentController::class, 'chunkData']);