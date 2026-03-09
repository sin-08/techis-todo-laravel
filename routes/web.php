<?php

use App\Http\Controllers\QuizController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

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
Route::get('/quiz', function (){
    return view('question.quiz');
    });
Route::get('/quiz2', [QuizController::class, 'index']);
Route::get('/quiz3', [QuizController::class, 'show']);
Route::get('/quiz4', [QuizController::class, 'quiz4_show']);
Route::get('/quiz5', [QuizController::class, 'login']);
Route::get('/quiz6', [App\Http\Controllers\QuizController::class, 'quiz6_show'])->name('quiz6_test');
Route::get('/quiz7', [App\Http\Controllers\QuizController::class, 'quiz7_show']);
Route::get('/quiz8', [App\Http\Controllers\QuizController::class, 'quiz8_redirect']);
Route::get('/quiz9/{id}', [App\Http\Controllers\QuizController::class, 'quiz9_show'])->name('quiz9_test');
Route::post('/quiz9/{id}', [App\Http\Controllers\QuizController::class, 'quiz9_show'])->name('quiz9_post');
Route::get('/quiz10', [App\Http\Controllers\QuizController::class, 'quiz10_show'])->name('quiz10_test');
Route::post('/quiz10/store', [App\Http\Controllers\QuizController::class, 'quiz10_store'])->name('quiz10_test2');
Route::get('/quiz11/all', [App\Http\Controllers\QuizController::class, 'quiz11_show_all']);
Route::get('/quiz11/get', [App\Http\Controllers\QuizController::class, 'quiz11_show_get']);
Route::get('/quiz12/{id}', [App\Http\Controllers\QuizController::class, 'quiz12_show'])->name('quiz12_test');
Route::post('/quiz12/update/{id}', [App\Http\Controllers\QuizController::class, 'quiz12_update'])->name('quiz12_test2');
Route::get('/quiz12/delete/{id}', [App\Http\Controllers\QuizController::class, 'quiz12_delete'])->name('quiz12_test3');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
// 一覧画面
Route::get('/', [UserController::class, 'index'])->name('users.index');
// 登録画面
Route::get('/create', [UserController::class, 'create'])->name('users.create');
// 保存処理
Route::post('/store', [UserController::class, 'store'])->name('users.store');
// 編集画面
Route::get('/edit/{id}', [UserController::class, 'edit'])->name('users.edit');
// 更新処理
Route::post('/update/{id}', [UserController::class, 'update'])->name('users.update');
// 削除処理
Route::post('/delete/{id}', [UserController::class, 'destroy'])->name('users.destroy');