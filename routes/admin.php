<?php

use App\Http\Controllers\Admin\BlogPostController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\LaboratoryController;
use App\Http\Controllers\Admin\LaboratoryQuestionsController;
use App\Http\Controllers\Admin\LessonQuestionsController;
use App\Http\Controllers\Admin\LevelController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\ModuleController;
use App\Http\Controllers\Admin\CourseFeatureController;
use App\Http\Controllers\Admin\LessonController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\StaticPageController;
use App\Http\Controllers\Admin\TwoFactorAuthenticatedSessionController;
use App\Http\Controllers\Admin\TwoFactorAuthenticationController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\InstancesController;
use App\Http\Controllers\Admin\CommentController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\EnrolementController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\ConfirmedTwoFactorAuthenticationController;
use App\Http\Middleware\Admin\TwoFactorAutheticationMiddleware;
use App\Http\Middleware\AdminMiddleware;

Route::get('signin', [LoginController::class, 'index'])->name('login.show');
Route::post('signin', [LoginController::class, 'handle'])->name('login.handle');

Route::middleware(AdminMiddleware::class)->group(function () {
    Route::get('/two-factor-challenge', [TwoFactorAuthenticatedSessionController::class, 'create'])
        ->name('two-factor.login');

    Route::post('/two-factor-challenge', [TwoFactorAuthenticatedSessionController::class, 'store'])
        ->name('two-factor.login.store');
});

Route::middleware([AdminMiddleware::class, TwoFactorAutheticationMiddleware::class])->group(function () {
    Route::get('/two-factor-authentication/settings',
        [TwoFactorAuthenticationController::class, 'index'])->name('two-fa.index');
    Route::post('/two-factor-authentication', [TwoFactorAuthenticationController::class, 'store'])
        ->name('two-fa.enable');
    Route::delete('/two-factor-authentication', [TwoFactorAuthenticationController::class, 'destroy'])
        ->name('two-fa.disable');
    Route::post('/two-factor-authentication/confirm', [ConfirmedTwoFactorAuthenticationController::class, 'store'])
        ->name('two-fa.confirm');

    Route::get('/', DashboardController::class)->name('dashboard');

    Route::resource('course', CourseController::class);
    Route::put('course-features/{course}', CourseFeatureController::class)
        ->name('course-features.update');

    Route::resource('module', ModuleController::class);

    Route::resource('lesson', LessonController::class);
    Route::put('lesson-questions/{lesson}', LessonQuestionsController::class)
        ->name('lesson-questions.update');

    Route::resource('laboratory', LaboratoryController::class);
    Route::put('laboratory-questions/{laboratory}', LaboratoryQuestionsController::class)
        ->name('laboratory-questions.update');

    Route::resource('category', CategoryController::class)
        ->only('index');

    Route::resource('level', LevelController::class)
        ->only('index');

    Route::resource('faq', FaqController::class)
        ->only('index');

    Route::resource('static-page', StaticPageController::class);

    Route::resource('user', UserController::class);
    Route::resource('instance', InstancesController::class);
    Route::resource('comment', CommentController::class);
    Route::resource('review-course', ReviewController::class);
    Route::resource('review-laboratory', ReviewController::class);
    Route::resource('review-module', ReviewController::class);
    Route::resource('enrolement', EnrolementController::class);
    Route::resource('notification', NotificationController::class);
    Route::resource('invoice', InvoiceController::class);

    Route::get('settings', [SettingsController::class, 'index'])->name('settings.index');

    Route::resource('blog/post', BlogPostController::class)->names('blog.post');
});
