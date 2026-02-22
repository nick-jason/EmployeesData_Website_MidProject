<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeesController;

Route::get('/', function () {
    return redirect('/home');
});

Route::get('/home', function () {
    return view('home');
});

Route::get('/about-us', function () {
    return view('about-us');
});

Route::get('/view-employees', [EmployeesController::class,'showEmployees']);

Route::get('/add-employees', [EmployeesController::class, 'showCreate']);
Route::post('/create', [EmployeesController::class, 'createEmployees']);

Route::get('/employee/{id}',[EmployeesController::class, 'showUpdate'])->name('showUpdate');
Route::patch('/employee/{id}', [EmployeesController::class, 'updateEmployees']);

Route::delete('/delete/{id}', [EmployeesController::class, 'delete'])->name('delete');