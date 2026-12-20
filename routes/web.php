<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

/*
| واجهات الموقع (UI فقط): ما في تسجيل دخول ولا قاعدة بيانات لسا.
*/

Route::get('/', [PageController::class, 'home'])->name('home');

Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');
Route::get('/enroll/{course?}', [CourseController::class, 'enroll'])->name('enroll');

Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/login', [PageController::class, 'login'])->name('login');
Route::get('/register', [PageController::class, 'register'])->name('register');
Route::get('/terms', [PageController::class, 'terms'])->name('terms');
Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');

// لوحة الطالب (واجهة فقط، بدون تسجيل دخول لسا)
Route::view('/dashboard', 'pages.student.dashboard')->name('dashboard');

// لوحة الإدارة (واجهة فقط ببيانات تجريبية، بدون تسجيل دخول لسا)
Route::view('/admin', 'pages.admin.dashboard')->name('admin');
Route::view('/admin/login', 'pages.admin.login')->name('admin.login');
