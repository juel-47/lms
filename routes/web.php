<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Public Routes
Route::get('/', [App\Http\Controllers\CourseController::class, 'index'])->name('home');
Route::get('/courses', [App\Http\Controllers\CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{course:slug}', [App\Http\Controllers\CourseController::class, 'show'])->name('courses.show');
Route::get('/courses/{course}/stream-trailer', [App\Http\Controllers\CourseController::class, 'streamTrailer'])->name('courses.stream-trailer');

Route::get('/dashboard', function () {
    if (\Illuminate\Support\Facades\Auth::check()) {
        if (\Illuminate\Support\Facades\Auth::user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $enrolledCourses = App\Models\Enrollment::where('user_id', \Illuminate\Support\Facades\Auth::id())
            ->with(['course.instructor', 'course.sections.lessons.progress'])
            ->get()
            ->map(function ($enrollment) {
                $totalLessons = 0;
                $completedLessons = 0;
                foreach ($enrollment->course->sections as $section) {
                    $totalLessons += $section->lessons->count();
                    $completedLessons += $section->lessons->where('progress.is_completed', true)->count();
                }
                $enrollment->progress_percentage = $totalLessons > 0 ? round(($completedLessons / $totalLessons) * 100) : 0;
                return $enrollment;
            });

        return Inertia::render('Student/MyLearning', [
            'enrolledCourses' => $enrolledCourses,
        ]);
    }
    return Inertia::render('Welcome');
})->name('dashboard');

// Redirection logic is now handled in auth controllers based on roles

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Cart Routes
    // Route::get('/cart', [App\Http\Controllers\CartController::class, 'index'])->name('cart.index');
    // Route::post('/cart/add/{course}', [App\Http\Controllers\CartController::class, 'add'])->name('cart.add');
    // Route::delete('/cart/remove/{id}', [App\Http\Controllers\CartController::class, 'remove'])->name('cart.remove');

    // Checkout & Enrollment
    Route::get('/checkout', [App\Http\Controllers\EnrollmentController::class, 'checkout'])->name('checkout');
    Route::post('/enroll', [App\Http\Controllers\EnrollmentController::class, 'enroll'])->name('enroll');
    Route::get('/bkash/callback', [App\Http\Controllers\EnrollmentController::class, 'bkashCallback'])->name('bkash.callback');
    // Course Player & Learning
    Route::get('/courses/{course:slug}/learn/{lesson:slug?}', [\App\Http\Controllers\CoursePlayerController::class, 'index'])->name('courses.learn');
    Route::post('/lessons/{lesson}/progress', [\App\Http\Controllers\CoursePlayerController::class, 'toggleComplete'])->name('lessons.progress');
});
// Cart Routes
    Route::get('/cart', [App\Http\Controllers\CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{course}', [App\Http\Controllers\CartController::class, 'add'])->name('cart.add');
    Route::delete('/cart/remove/{id}', [App\Http\Controllers\CartController::class, 'remove'])->name('cart.remove');


// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('courses', App\Http\Controllers\Admin\CourseController::class);
    Route::resource('categories', App\Http\Controllers\Admin\CategoryController::class);
    Route::get('/users', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/role', [App\Http\Controllers\Admin\UserController::class, 'updateRole'])->name('users.updateRole');
    
    // Curriculum Builder - Sections
    Route::get('/courses/{course}/curriculum', [App\Http\Controllers\Admin\CourseController::class, 'curriculum'])->name('courses.curriculum');
    Route::post('/courses/{course}/sections', [App\Http\Controllers\Admin\SectionController::class, 'store'])->name('courses.sections.store');
    Route::put('/courses/{course}/sections/{section}', [App\Http\Controllers\Admin\SectionController::class, 'update'])->name('courses.sections.update');
    Route::delete('/courses/{course}/sections/{section}', [App\Http\Controllers\Admin\SectionController::class, 'destroy'])->name('courses.sections.destroy');
    Route::post('/courses/{course}/sections/reorder', [App\Http\Controllers\Admin\SectionController::class, 'reorder'])->name('courses.sections.reorder');
    
    // Curriculum Builder - Lessons
    Route::post('/courses/{course}/sections/{section}/lessons', [App\Http\Controllers\Admin\LessonController::class, 'store'])->name('courses.sections.lessons.store');
    Route::put('/courses/{course}/sections/{section}/lessons/{lesson}', [App\Http\Controllers\Admin\LessonController::class, 'update'])->name('courses.sections.lessons.update');
    Route::delete('/courses/{course}/sections/{section}/lessons/{lesson}', [App\Http\Controllers\Admin\LessonController::class, 'destroy'])->name('courses.sections.lessons.destroy');
    Route::post('/courses/{course}/sections/{section}/lessons/reorder', [App\Http\Controllers\Admin\LessonController::class, 'reorder'])->name('courses.sections.lessons.reorder');
});

// Protected video streaming (requires authentication)
// Public video streaming (Controller handles auth logic)
Route::get('/lessons/{lesson}/stream', [App\Http\Controllers\Admin\LessonController::class, 'streamVideo'])->name('lessons.stream');

Route::middleware('auth')->group(function () {
    // Other auth routes if any
});

require __DIR__.'/auth.php';
