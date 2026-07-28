<?php

use App\Http\Controllers\BasicController;
use App\Http\Controllers\FormController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BasicController::class, 'home'])->name('home');
Route::get('/application', [BasicController::class, 'application'])->name('application');
Route::get('/view', [BasicController::class, 'view'])->name('view');
Route::get('/admin', [BasicController::class, 'admin'])->name('admin');
Route::get('/loguot', [BasicController::class, 'loguot'])->name('loguot');

Route::get('/log', [BasicController::class, 'log'])->name('log');
Route::get('/reg', [BasicController::class, 'reg'])->name('reg');

Route::post('/log', [FormController::class, 'log'])->name('log.form');
Route::post('/reg', [FormController::class, 'reg'])->name('reg.form');

Route::post('/application', [FormController::class, 'application'])->name('application.form');
Route::post('/view', [FormController::class, 'comment'])->name('comment.form');
Route::post('/admin', [FormController::class, 'admin'])->name('admin.upd');