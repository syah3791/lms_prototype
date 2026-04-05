<?php

use App\Http\Controllers\AdminMaterialController;
use App\Http\Controllers\AdminQuizController;
use App\Http\Controllers\AdminQuizResultController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\QuizController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/materials', [MaterialController::class, 'index'])->name('materials');
    Route::get('/materials/{material}', [MaterialController::class, 'show'])->name('materials.show');

    Route::get('/quiz', [QuizController::class, 'list'])->name('quiz.list');
    Route::get('/quiz/{quiz}', [QuizController::class, 'index'])->name('quiz');
    Route::post('/quiz/{quiz}/submit', [QuizController::class, 'submit'])->name('quiz.submit');
    Route::get('/quiz/{quiz}/result', [QuizController::class, 'result'])->name('quiz.result');

    Route::middleware('admin')->group(function () {
        Route::prefix('admin')->name('admin.')->group(function () {
            Route::get('/materials', [AdminMaterialController::class, 'index'])->name('materials.index');
            Route::post('/materials', [AdminMaterialController::class, 'store'])->name('materials.store');
            Route::put('/materials/{material}', [AdminMaterialController::class, 'update'])->name('materials.update');
            Route::delete('/materials/{material}', [AdminMaterialController::class, 'destroy'])->name('materials.destroy');

            Route::get('/quizzes', [AdminQuizController::class, 'index'])->name('quizzes.index');
            Route::get('/quizzes/results', [AdminQuizResultController::class, 'index'])->name('quizzes.results');
            Route::post('/quizzes', [AdminQuizController::class, 'store'])->name('quizzes.store');
            Route::get('/quizzes/{quiz}/edit', [AdminQuizController::class, 'edit'])->name('quizzes.edit');
            Route::put('/quizzes/{quiz}', [AdminQuizController::class, 'update'])->name('quizzes.update');
            Route::delete('/quizzes/{quiz}', [AdminQuizController::class, 'destroy'])->name('quizzes.destroy');

            Route::post('/quizzes/{quiz}/questions', [AdminQuizController::class, 'storeQuestion'])->name('quizzes.questions.store');
            Route::put('/questions/{question}', [AdminQuizController::class, 'updateQuestion'])->name('questions.update');
            Route::delete('/questions/{question}', [AdminQuizController::class, 'destroyQuestion'])->name('questions.destroy');
        });
    });
});

Route::get('/', function () {
    return redirect('/login');
});
