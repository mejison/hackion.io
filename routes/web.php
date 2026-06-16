<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\LaboratoryController;
use App\Http\Controllers\PageController;
use App\Http\Middleware\EnsureUserIsSubscribed;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/preguntas-frecuentes', [PageController::class, 'faq'])->name('faq');
Route::get('/legal', [PageController::class, 'legal'])->name('legal');
Route::get('/privacidad', [PageController::class, 'privacy'])->name('privacy');
Route::get('ranking', [PageController::class, 'ranking'])->name('ranking');
Route::get('/planes-y-precios', [PageController::class, 'pricing'])->name('pricing');

Route::prefix('cursos')->name('courses.')->group(function () {
    Route::get('/', [CourseController::class, 'index'])->name('index');
    Route::get('/{course}/iniciar', [CourseController::class, 'start'])
        ->name('start')
        ->middleware(['auth', EnsureUserIsSubscribed::class]);
    Route::get('/{course}', [CourseController::class, 'show'])->name('show');
});

Route::prefix('modulos')->name('modules.')->group(function () {
    Route::get('/', [\App\Http\Controllers\ModuleController::class, 'index'])->name('index');
    Route::get('{slug}', [\App\Http\Controllers\ModuleController::class, 'show'])->name('show');
    Route::get('/{slug}/iniciar', [\App\Http\Controllers\ModuleController::class, 'start'])
        ->name('start')
        ->middleware(['auth', EnsureUserIsSubscribed::class]);
});

Route::get('leccion/{slug}', [\App\Http\Controllers\LessonController::class, 'show'])
    ->name('lessons.show');

Route::prefix('cuenta')->middleware('auth')->name('account.')->group(function () {
    Route::get('favoritos', [\App\Http\Controllers\Account\FavoritesController::class, 'index'])
        ->name('favorites');
    Route::get('favoritos/toggle', [\App\Http\Controllers\Account\FavoritesController::class, 'toggle'])
        ->name('favorites.toggle');
    Route::get('ajustes', \App\Http\Controllers\Account\SettingsController::class)
        ->name('settings');
    Route::get('facturacion', [\App\Http\Controllers\Account\BillingController::class, 'index'])
        ->name('billing');
    Route::get('card-setup', [\App\Http\Controllers\Account\BillingController::class, 'setupCreditCard'])
        ->name('card-setup');
    Route::get('payment-confirm', [\App\Http\Controllers\Account\BillingController::class, 'paymentConfirm'])
        ->name('payment-confirm');
    Route::post('password-confirm', [\App\Http\Controllers\Account\SettingsController::class, 'passwordConfirm'])
        ->name('password-confirm');
    Route::get('learning', [\App\Http\Controllers\Account\LearningController::class, 'index'])
        ->name('learning');
});

Route::prefix('laboratorios')->as('laboratories.')->group(function () {
    Route::get('/', [LaboratoryController::class, 'index'])->name('index');
    Route::get('{slug}', [LaboratoryController::class, 'show'])->name('show');
});

Route::prefix('publicaciones')->name('blog.')->group(function () {
    Route::get('/', [\App\Http\Controllers\BlogController::class, 'index'])->name('index');
    Route::get('{category}', [\App\Http\Controllers\BlogController::class, 'showCategory'])->name('category-show');
    Route::get('{category}/{post}', [\App\Http\Controllers\BlogController::class, 'showPost'])->name('post-show');
});
