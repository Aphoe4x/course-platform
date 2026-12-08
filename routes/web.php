<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrolmentController;
use App\Http\Controllers\LearningController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\MaterialDownloadController;
use App\Http\Controllers\ProgressController;
use App\Http\Controllers\QuizAttemptController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\Tutor\CourseController as TutorCourseController;
use App\Http\Controllers\Tutor\LessonController as TutorLessonController;
use App\Http\Controllers\Tutor\MaterialController as TutorMaterialController;
use App\Http\Controllers\Tutor\QuestionController as TutorQuestionController;
use App\Http\Controllers\Tutor\QuizController as TutorQuizController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');
Route::get('/courses/{course}/lessons/{lesson}', [LessonController::class, 'show'])->name('lessons.show');

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->middleware('throttle:10,1');

    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:20,1');
});

Route::middleware('auth')->group(function () {
    Route::get('/learning', [LearningController::class, 'index'])->name('learning.index');

    Route::post('/courses/{course}/enrol', [EnrolmentController::class, 'store'])->name('enrolments.store');
    Route::delete('/courses/{course}/enrol', [EnrolmentController::class, 'destroy'])->name('enrolments.destroy');

    Route::post('/lessons/{lesson}/complete', [ProgressController::class, 'store'])->name('lessons.complete');
    Route::delete('/lessons/{lesson}/complete', [ProgressController::class, 'destroy'])->name('lessons.incomplete');

    Route::get('/materials/{material}/download', MaterialDownloadController::class)->name('materials.download');

    Route::get('/quizzes/{quiz}', [QuizController::class, 'show'])->name('quizzes.show');
    Route::post('/quizzes/{quiz}/submit', [QuizController::class, 'submit'])->name('quizzes.submit');
    Route::get('/quizzes/{quiz}/attempts/{attempt}', [QuizAttemptController::class, 'show'])->name('quizzes.result');

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});

Route::middleware(['auth', 'tutor'])->prefix('tutor')->name('tutor.')->group(function () {
    Route::get('/courses', [TutorCourseController::class, 'index'])->name('courses.index');
    Route::get('/courses/create', [TutorCourseController::class, 'create'])->name('courses.create');
    Route::post('/courses', [TutorCourseController::class, 'store'])->name('courses.store');
    Route::get('/courses/{course}/edit', [TutorCourseController::class, 'edit'])->name('courses.edit');
    Route::put('/courses/{course}', [TutorCourseController::class, 'update'])->name('courses.update');
    Route::delete('/courses/{course}', [TutorCourseController::class, 'destroy'])->name('courses.destroy');
    Route::patch('/courses/{course}/publish', [TutorCourseController::class, 'publish'])->name('courses.publish');
    Route::patch('/courses/{course}/unpublish', [TutorCourseController::class, 'unpublish'])->name('courses.unpublish');

    Route::get('/courses/{course}/lessons/create', [TutorLessonController::class, 'create'])->name('lessons.create');
    Route::post('/courses/{course}/lessons', [TutorLessonController::class, 'store'])->name('lessons.store');
    Route::get('/lessons/{lesson}/edit', [TutorLessonController::class, 'edit'])->name('lessons.edit');
    Route::put('/lessons/{lesson}', [TutorLessonController::class, 'update'])->name('lessons.update');
    Route::delete('/lessons/{lesson}', [TutorLessonController::class, 'destroy'])->name('lessons.destroy');

    Route::post('/courses/{course}/materials', [TutorMaterialController::class, 'store'])->name('materials.store');
    Route::delete('/materials/{material}', [TutorMaterialController::class, 'destroy'])->name('materials.destroy');

    Route::get('/courses/{course}/quizzes/create', [TutorQuizController::class, 'create'])->name('quizzes.create');
    Route::post('/courses/{course}/quizzes', [TutorQuizController::class, 'store'])->name('quizzes.store');
    Route::get('/quizzes/{quiz}/edit', [TutorQuizController::class, 'edit'])->name('quizzes.edit');
    Route::put('/quizzes/{quiz}', [TutorQuizController::class, 'update'])->name('quizzes.update');
    Route::delete('/quizzes/{quiz}', [TutorQuizController::class, 'destroy'])->name('quizzes.destroy');

    Route::get('/quizzes/{quiz}/questions/create', [TutorQuestionController::class, 'create'])->name('questions.create');
    Route::post('/quizzes/{quiz}/questions', [TutorQuestionController::class, 'store'])->name('questions.store');
    Route::get('/questions/{question}/edit', [TutorQuestionController::class, 'edit'])->name('questions.edit');
    Route::put('/questions/{question}', [TutorQuestionController::class, 'update'])->name('questions.update');
    Route::delete('/questions/{question}', [TutorQuestionController::class, 'destroy'])->name('questions.destroy');
});
