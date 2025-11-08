<?php

use App\Http\Controllers\Frontend\CategoryController;
use App\Http\Controllers\Frontend\CourseController;
use App\Http\Controllers\Frontend\ExerciseController;
use App\Http\Controllers\Frontend\ExerciseSubmissionController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\LessonController;
use App\Http\Controllers\Frontend\SearchController;
use App\Http\Controllers\Frontend\SectionController;
use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


// change language Route
Route::get('lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'ar'])) {
        session(['locale' => $locale]);
    }
    return back();
})->name('lang.switch');
// End change language Route

Route::redirect('here', 'there');

// Home Route
Route::get('/', [HomeController::class, 'index'])->name('home')->middleware('throttle:limit5');

// Profile Route
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Category Route
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/{slug}', [CategoryController::class, 'showCategoryCourses'])->name('categories.show');

// Search Route
Route::get('/search', [SearchController::class, 'index'])->name('search.index');
// course Route
Route::middleware('auth')->group(function () {
Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{slug}', [CourseController::class, 'showCourse'])->name('courses.show');
Route::get('/sections/{section}', [SectionController::class, 'show'])->name('sections.show');
Route::get('/lessons/{id}', [LessonController::class, 'showLesson'])->name('lessons.show');
Route::get('/lessons/{id}/watch', [LessonController::class, 'watchLesson'])->name('lessons.watch');
// routes/web.php
Route::get('/lessons/{lesson}/exercise', [ExerciseController::class, 'showByLesson'])->name('lessons.exercise');

Route::post('/lessons/{lesson}/exercise/submit', [ExerciseSubmissionController::class, 'store'])->name('exercises.submit');

});

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/services', function () {
    return view('services');
})->name('services');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');


Route::get('/test', function (Request $request) {

    if($request->header('AppKey') == '123') {
        return response()->json([
            'message' => 'success message from server'
        ]);
    }else
    {
        return response()->json([
            'message' => 'fail message from server'
        ]);
    }
});


require __DIR__ . '/auth.php';
