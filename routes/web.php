<?php

use App\Http\Controllers\Admin\ApiController as A;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\StudentAuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Student\DashboardController as StudentDashboard;
use App\Http\Controllers\Student\LearnController;
use App\Http\Controllers\Trainer\ApiController as TA;
use App\Http\Controllers\Trainer\TrainerController as T;
use App\Http\Middleware\TrainerOwnsCourse;
use Illuminate\Support\Facades\Route;

/*
| الموقع العام: الدورات والمحتوى من قاعدة البيانات (بتديرها لوحة الإدارة).
*/

Route::get('/', [PageController::class, 'home'])->name('home');

// زر اللغة: عربي / English. بيرجع لنفس الصفحة
Route::get('/lang/{locale}', [PageController::class, 'language'])->name('lang');

Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');
Route::get('/enroll/{course?}', [CourseController::class, 'enroll'])->name('enroll');
Route::post('/enroll', [FormController::class, 'enroll'])->middleware('throttle:10,1')->name('enroll.store');

Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [FormController::class, 'contact'])->middleware('throttle:10,1')->name('contact.store');
Route::get('/terms', [PageController::class, 'terms'])->name('terms');
Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');

// حسابات الطلاب
Route::middleware('guest')->group(function () {
    Route::get('/login', [PageController::class, 'login'])->name('login');
    Route::post('/login', [StudentAuthController::class, 'login'])->middleware('throttle:6,1');
    Route::get('/register', [PageController::class, 'register'])->name('register');
    Route::post('/register', [StudentAuthController::class, 'register'])->middleware('throttle:6,1');
});
Route::post('/logout', [StudentAuthController::class, 'logout'])->middleware('auth')->name('logout');

// لوحة الطالب (لازم تسجيل دخول): اللوحة، التقديم على دورة، صفحة الدورة بخطواتها
Route::middleware('auth')->prefix('dashboard')->group(function () {
    Route::get('/', [StudentDashboard::class, 'index'])->name('dashboard');
    Route::post('/apply', [StudentDashboard::class, 'apply'])->middleware('throttle:10,1')->name('dashboard.apply');
    Route::get('/requests/{enrollment}/receipt', [StudentDashboard::class, 'receipt'])->name('dashboard.receipt');
    Route::post('/requests/{enrollment}/cancel', [StudentDashboard::class, 'cancel'])->name('dashboard.cancel');
    Route::post('/support', [StudentDashboard::class, 'support'])->middleware('throttle:10,1')->name('dashboard.support');
    Route::put('/profile', [StudentDashboard::class, 'profile'])->name('dashboard.profile');
    Route::put('/password', [StudentDashboard::class, 'password'])->middleware('throttle:6,1')->name('dashboard.password');
    Route::post('/password/set', [StudentDashboard::class, 'setPassword'])->middleware('throttle:10,1')->name('dashboard.password.set');
    Route::post('/notifications/seen', [StudentDashboard::class, 'notesSeen'])->name('dashboard.seen');
    Route::get('/certificates/{certificate}', [StudentDashboard::class, 'certificate'])->name('dashboard.certificate');
    Route::get('/submissions/{submission}/file', [StudentDashboard::class, 'submissionFile'])->name('dashboard.submission');

    Route::get('/courses/{slug}', [LearnController::class, 'show'])->name('learn');
    Route::post('/courses/{slug}/steps/{key}', [LearnController::class, 'step'])->where('key', '[lt]\\d+')->name('learn.step');
    Route::post('/courses/{slug}/tasks/{task}', [LearnController::class, 'submit'])->middleware('throttle:20,1')->name('learn.submit');
    Route::post('/courses/{slug}/tasks/{task}/start', [LearnController::class, 'start'])->middleware('throttle:20,1')->name('learn.start');
});

// حسابات المدرّبين (guard trainer): الإدارة بتضيف المدرّب بإيميله وبيوصله رابط تعيين كلمة السر
Route::prefix('trainer')->group(function () {
    Route::middleware('guest:trainer')->group(function () {
        Route::get('/login', [T::class, 'showLogin'])->name('trainer.login');
        Route::post('/login', [T::class, 'login'])->middleware('throttle:6,1');
        Route::get('/forgot', [T::class, 'showForgot'])->name('trainer.forgot');
        Route::post('/forgot', [T::class, 'sendForgot'])->middleware('throttle:5,1');
    });
    // رابط الإيميل بيشتغل حتى لو المدرّب داخل من قبل
    Route::get('/password/{token}', [T::class, 'showPassword'])->name('trainer.password');
    Route::post('/password', [T::class, 'setPassword'])->middleware('throttle:10,1')->name('trainer.password.set');

    // لوحة المدرّب: دوراته هو فقط (المحتوى، المهام، الملفات، الطلاب والتصحيح). TrainerOwnsCourse بيمنع أي عنصر من دورة مدرّب ثاني
    Route::middleware('auth:trainer')->group(function () {
        Route::get('/', [T::class, 'home'])->name('trainer');
        Route::post('/logout', [T::class, 'logout'])->name('trainer.logout');

        Route::middleware(TrainerOwnsCourse::class)->group(function () {
            Route::get('/submissions/{submission}/file', [TA::class, 'submissionFile'])->name('trainer.submission');

            Route::prefix('api')->group(function () {
                Route::put('/courses/{slug}', [TA::class, 'courseUpdate']);
                Route::post('/courses/{slug}/modules', [TA::class, 'moduleStore']);
                Route::post('/courses/{slug}/modules/order', [TA::class, 'moduleOrder']);
                Route::post('/courses/{slug}/tasks', [TA::class, 'taskStore']);
                Route::post('/courses/{slug}/files', [TA::class, 'fileStore']);
                Route::post('/uploads', [TA::class, 'uploadChunk']); // فيديو كبير على قطع

                Route::put('/modules/{module}', [TA::class, 'moduleUpdate']);
                Route::delete('/modules/{module}', [TA::class, 'moduleDestroy']);
                Route::post('/modules/{module}/lessons', [TA::class, 'lessonStore']);
                Route::post('/modules/{module}/lessons/order', [TA::class, 'lessonOrder']);
                Route::post('/lessons/{lesson}', [TA::class, 'lessonUpdate']);
                Route::delete('/lessons/{lesson}', [TA::class, 'lessonDestroy']);
                Route::post('/tasks/{task}', [TA::class, 'taskUpdate']);
                Route::delete('/tasks/{task}', [TA::class, 'taskDestroy']);
                Route::delete('/files/{file}', [TA::class, 'fileDestroy']);
                Route::post('/submissions/{submission}/grade', [TA::class, 'submissionGrade']);
            });
        });
    });
});

// دخول الإدارة (حسابات منفصلة: guard admin)
Route::middleware('guest:admin')->group(function () {
    Route::get('/admin/login', [AdminAuthController::class, 'show'])->name('admin.login');
    Route::post('/admin/login', [AdminAuthController::class, 'login'])->middleware('throttle:6,1');
});

// لوحة الإدارة وكل تعديلاتها
Route::middleware('auth:admin')->prefix('admin')->group(function () {
    Route::get('/', DashboardController::class)->name('admin');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
    Route::get('/submissions/{submission}/file', [A::class, 'submissionFile'])->name('admin.submission');
    Route::get('/enrollments/{enrollment}/receipt', [A::class, 'receipt'])->name('admin.receipt');

    Route::prefix('api')->group(function () {
        Route::post('/courses', [A::class, 'courseStore']);
        Route::put('/courses/{slug}', [A::class, 'courseUpdate']);
        Route::delete('/courses/{slug}', [A::class, 'courseDestroy']);
        Route::post('/courses/{slug}/image', [A::class, 'courseImage']);
        Route::delete('/courses/{slug}/image', [A::class, 'courseImageReset']);
        Route::post('/courses/{slug}/duplicate', [A::class, 'courseDuplicate']);
        Route::post('/courses/{slug}/modules', [A::class, 'moduleStore']);
        Route::post('/courses/{slug}/modules/order', [A::class, 'moduleOrder']);
        Route::post('/courses/{slug}/tasks', [A::class, 'taskStore']);
        Route::post('/courses/{slug}/files', [A::class, 'fileStore']);
        Route::post('/uploads', [A::class, 'uploadChunk']); // فيديو كبير على قطع

        Route::put('/modules/{module}', [A::class, 'moduleUpdate']);
        Route::delete('/modules/{module}', [A::class, 'moduleDestroy']);
        Route::post('/modules/{module}/lessons', [A::class, 'lessonStore']);
        Route::post('/modules/{module}/lessons/order', [A::class, 'lessonOrder']);
        Route::post('/lessons/{lesson}', [A::class, 'lessonUpdate']); // POST عشان المرفقات
        Route::delete('/lessons/{lesson}', [A::class, 'lessonDestroy']);
        Route::post('/tasks/{task}', [A::class, 'taskUpdate']);
        Route::delete('/tasks/{task}', [A::class, 'taskDestroy']);
        Route::delete('/files/{file}', [A::class, 'fileDestroy']);

        Route::post('/categories', [A::class, 'categorySave']);
        Route::put('/categories/{category}', [A::class, 'categorySave']);
        Route::delete('/categories/{category}', [A::class, 'categoryDestroy']);
        Route::post('/trainers', [A::class, 'trainerSave']);
        Route::post('/trainers/{trainer}', [A::class, 'trainerSave']);
        Route::delete('/trainers/{trainer}', [A::class, 'trainerDestroy']);
        Route::post('/trainers/{trainer}/invite', [A::class, 'trainerInvite'])->middleware('throttle:10,1');

        Route::post('/students', [A::class, 'studentStore']);
        Route::put('/students/{enrollment}', [A::class, 'studentUpdate']);
        Route::post('/requests/{enrollment}/{decision}', [A::class, 'requestDecide'])->whereIn('decision', ['approve', 'reject']);
        Route::post('/submissions/{submission}/grade', [A::class, 'submissionGrade']);
        Route::post('/payments', [A::class, 'paymentStore']);
        Route::post('/payments/{payment}/paid', [A::class, 'paymentPaid']);
        Route::post('/certificates', [A::class, 'certificateStore']);
        Route::post('/certificates/{certificate}/issue', [A::class, 'certificateIssue']);
        Route::post('/messages/{message}/read', [A::class, 'messageRead']);
        Route::post('/messages/{message}/reply', [A::class, 'messageReply']);

        Route::put('/settings', [A::class, 'settings']);
        Route::post('/admins', [A::class, 'adminStore']);
        Route::put('/content', [A::class, 'contentSave']);
        Route::post('/content/publish', [A::class, 'contentPublish']);
        Route::post('/content/revert', [A::class, 'contentRevert']);
        Route::post('/content/image', [A::class, 'contentImage']);
    });
});
