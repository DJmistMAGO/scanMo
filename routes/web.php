<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/join', [StudentController::class, 'joinForm'])->name('join');
Route::post('/join', [StudentController::class, 'join']);
Route::get('/play/{room}', [StudentController::class, 'play'])->name('play.show');
Route::post('/play/{room}/answer', [StudentController::class, 'answer'])->name('play.answer');
Route::get('/play/{room}/state', [StudentController::class, 'state'])->name('play.state');
Route::post('/play/{room}/exit', [StudentController::class, 'exit'])->name('play.exit');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/quizzes', [QuizController::class, 'index'])->name('quizzes.index');
    Route::get('/quizzes/create', [QuizController::class, 'create'])->name('quizzes.create');
    Route::post('/quizzes', [QuizController::class, 'store'])->name('quizzes.store');
    Route::get('/quizzes/{quiz}/edit', [QuizController::class, 'edit'])->name('quizzes.edit');
    Route::put('/quizzes/{quiz}', [QuizController::class, 'update'])->name('quizzes.update');
    Route::delete('/quizzes/{quiz}', [QuizController::class, 'destroy'])->name('quizzes.destroy');
    Route::post('/quizzes/{quiz}/publish', [QuizController::class, 'publish'])->name('quizzes.publish');
    Route::post('/quizzes/{quiz}/archive', [QuizController::class, 'archive'])->name('quizzes.archive');
    Route::post('/quizzes/{quiz}/duplicate', [QuizController::class, 'duplicate'])->name('quizzes.duplicate');

    Route::post('/quizzes/{quiz}/questions', [QuestionController::class, 'store'])->name('questions.store');
    Route::put('/questions/{question}', [QuestionController::class, 'update'])->name('questions.update');
    Route::delete('/questions/{question}', [QuestionController::class, 'destroy'])->name('questions.destroy');
    Route::post('/questions/{question}/duplicate', [QuestionController::class, 'duplicate'])->name('questions.duplicate');

    Route::get('/quizzes/{quiz}/room/create', [RoomController::class, 'create'])->name('rooms.create');
    Route::post('/quizzes/{quiz}/room', [RoomController::class, 'store'])->name('rooms.store');
    Route::get('/rooms/{room}', [RoomController::class, 'show'])->name('rooms.show');
    Route::get('/rooms/{room}/state', [RoomController::class, 'state'])->name('rooms.state');
    Route::post('/rooms/{room}/control', [RoomController::class, 'control'])->name('rooms.control');
    Route::post('/rooms/{room}/hide', [RoomController::class, 'hide'])->name('rooms.hide');
    Route::post('/rooms/{room}/restore', [RoomController::class, 'restore'])->name('rooms.restore');
    Route::delete('/rooms/{room}', [RoomController::class, 'destroy'])->name('rooms.destroy');
});
