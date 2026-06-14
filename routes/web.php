<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\InstructorController; 
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/dashboard', [DashboardController::class,'index'])->name('dashboard');

    // --- التعديل البسيط لإثباتMulti-Auth ---

    // 1. مسارات متاحة لكل من المدير والمدرب
    Route::middleware(['role:admin|trainer'])->group(function () {
        // يسمح للكل بعرض الكورسات، إنشاء كورس، وتعديل كورس
        Route::resource('courses', CourseController::class)->except(['destroy']);
    });

    // 2. مسارات متاحة للمدير فقط (Admin)
    Route::middleware(['role:admin'])->group(function () {
        // المدير فقط يمكنه حذف كورس
        Route::delete('courses/{course}', [CourseController::class, 'destroy'])->name('courses.destroy');
        
        // المدير فقط يمكنه الاستيراد والتصدير
        Route::get('courses-export', [CourseController::class, 'export'])->name('courses.export');
        Route::post('courses-import', [CourseController::class, 'import'])->name('courses.import');
        Route::get('courses/export', [CourseController::class, 'export'])->name('courses.export'); // مكرر في كودك الأصلي، حافظت عليه

        // المدير فقط يمكنه إدارة المدربين والطلاب
        Route::resource('instructors', InstructorController::class);
        Route::resource('students', StudentController::class);
    });
});

require __DIR__.'/auth.php';