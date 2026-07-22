<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\FarmController;
use App\Http\Controllers\AnimalController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\SupervisorController;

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
//Index page
Route::get('/', function () {
    return view('index');
});

//Register Owner
Route::get('/owner-form', function(){
    return view('owner-form');
});
Route::post('/store_owner', [OwnerController::class,'store'])->name('owners.store');

//store farm
Route::get('/farm-form/{farm_id?}', [FarmController::class,'index']);
Route::post('/store-farm', [FarmController::class,'store'])->name('farms.store');

//store animal
Route::get('/animal-form', [AnimalController::class,'index']);
Route::post('/store-animal', [AnimalController::class,'store'])->name('animal.store');

//Register User
Route::get('/register-form', [AccountController::Class,'index']);
Route::get('/supervisor', [SupervisorController::Class,'index']);
Route::post('/statistics', [SupervisorController::Class,'statistics']);

Route::post('/store-user', [AccountController::Class,'createAccount'])->name('user.store');

//user login
Route::get('/login-form-u', function(){
    return view('login-user');
});
Route::post('/login_u', [AccountController::Class,'login_u'])->name('login_u');

//focal-point login
Route::get('/login-form-a', function(){
    return view('login-admin');
});
Route::post('/login_a', [AccountController::Class,'login_a'])->name('login_a');

//logout
Route::get('/logout', [AccountController::Class,'logout']);

Route::get('/governorate', [LocationController::Class,'governorate']);
 Route::post('/city', [LocationController::Class,'city']);
Route::post('/village', [LocationController::Class,'village']);

Route::get('/option', function(){
    return view('option');
});

//super Admins
Route::get('/superAdmin-form', [SuperAdminController::Class,'index']);
Route::post('/superAdmin-store', [SuperAdminController::Class,'createAccount'])->name('super.store');

//focal point register
Route::get('/focalPoint-form', [SuperAdminController::Class,'focal_index']);
Route::post('/focalPoint-store', [SuperAdminController::Class,'createFocal'])->name('focal.store');

//supervisor register
Route::get('/supervisor-form', [SuperAdminController::Class,'supervisor_index']);
Route::post('/supervisor-store', [SuperAdminController::Class,'createSupervisor'])->name('supervisor.store');

//owner farms
Route::get('/owner-farms', [FarmController::class,'owner_farms_index']);

//farm details
Route::get('/farms/{farm}', [FarmController::class,'owner_farm_details']);
