<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AdminController;
use App\Models\Project;

// 1. مسار الواجهة الرئيسية (البورتفوليو)
Route::get('/', function () {
    $projects = Project::all();
    return view('portfolio', compact('projects'));
})->name('home');

// 2. مسار إرسال نموذج التواصل (عام)
Route::post('/contact', [ContactController::class, 'store'])->name('contact.send');

// 3. مسارات تسجيل الدخول والخروج
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.custom');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 4. مسارات لوحة التحكم (مجمعة ومحمية بـ middleware)
Route::middleware('auth')->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    Route::post('/admin/messages', [AdminController::class, 'store'])->name('admin.messages.store');
    Route::put('/admin/messages/{id}', [AdminController::class, 'update'])->name('admin.messages.update');
    Route::patch('/admin/messages/{id}/toggle', [AdminController::class, 'toggleRead'])->name('admin.messages.toggle');
    Route::delete('/admin/messages/{id}', [AdminController::class, 'destroy'])->name('admin.messages.destroy');
});