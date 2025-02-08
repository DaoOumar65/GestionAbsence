<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DemandeController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\AbsenceController;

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
    return view('dashboard');
});


// Formulaire de création de demande
Route::get('/store', [LeaveRequestController::class, 'create'])->name('create');

 Route::get('/absence', function () {
    return view('absence');
});


Route::get('/demande/absence', [DemandeController::class, 'index'])->name('absence');


