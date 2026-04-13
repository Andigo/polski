<?php

use App\Http\Controllers\LetterController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SprawaObjController;
use App\Http\Controllers\SprawaInfController;
use App\Http\Controllers\Courses\AlfabetController;
use App\Http\Controllers\Courses\SprawaController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleControlller;
use App\Http\Controllers\Courses\KoniugacjaController;
use App\Http\Controllers\Courses\KoniugInfController;
use App\Http\Controllers\Courses\TimeController;
use App\Http\Controllers\Courses\SpeechpartController;
use App\Http\Controllers\Courses\RusWordController;
use App\Http\Controllers\Courses\PolWordController;
use App\Models\Letters\Category;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Middleware\NotStudent;
use App\Models\Role;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Auth::routes();
Route::get('/', function () { return view('layouts.base');})->name('enter');
Route::get('/lekcji', function () { return view('course.lekcji.index');})->name('lekcji');
Route::get('/alfabet', [AlfabetController::class, 'index'])->name('alfabet');
Route::get('/alfabet/{letter}', [AlfabetController::class, 'info'])->name('letter_info');
Route::get('/sprawy', [SprawaController::class, 'show'])->name('sprawy');
Route::get('/sprawy/{sprawa}', [SprawaController::class, 'show'])->name('spr_single');
Route::get('/czasowniki', [KoniugacjaController::class, 'show'])->name('czasownik');
Route::get('/czasownik/{koniugacja}', [KoniugacjaController::class, 'show'])->name('kon_single');
Route::get('/slowa', function () { return view('course.slowa.index');})->name('slowa');

Route::middleware(['auth'])->group(function () {
    Route::get('/user/cabinet', [UserController::class, 'show'])->name('cabinet');
    Route::get('/user/cabinet/self-update', [UserController::class, 'selfEdit'])->name('selfedit');
    Route::put('/user/cabinet/upd-save/{user}', [UserController::class, 'selfUpdate'])->name('selfUpdate');
});
Route::middleware([NotStudent::class])->group(function(){
    Route::get('/manage', function () { return view('admin.index');})->name('admin_home');
    Route::resource('manage/letters', LetterController::class);
    Route::resource('manage/letters/categories', CategoryController::class);
    Route::resource('manage/users', UserController::class);
    Route::resource('manage/sprawy', SprawaController::class);
    Route::resource('manage/sprawy/objects', SprawaObjController::class);
    Route::resource('manage/sprawy/info', SprawaInfController::class);
    Route::resource('manage/koniug', KoniugacjaController::class);    
    Route::resource('manage/time', TimeController::class);
    Route::resource('manage/koniuginfo', KoniugInfController::class);
    Route::resource('manage/speechparts', SpeechpartController::class);
    Route::resource('manage/ruswords', RusWordController::class);
    Route::resource('manage/polwords', PolWordController::class);
    Route::resource('manage/roles', RoleControlller::class);
    Route::get('manage/destroyed', [UserController::class, 'deleted']);
    Route::delete('manage/letters/del/{id}', [LetterController::class, 'destroy']);
});

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');