<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Categorycontroller;
use App\Http\Controllers\Todocontroller;
// Route::get('/', function () {
//     return view('welcome');
// });
route::resource('category', Categorycontroller::class);
route::resource('todo', Todocontroller::class);
Route::patch('/todo/{todo}/toggle-status', [TodoController::class, 'toggleStatus'])->name('todo.toggleStatus');
