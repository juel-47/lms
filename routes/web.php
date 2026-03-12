<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\ReviewController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Public Routes
Route::get('/', [App\Http\Controllers\CourseController::class, 'index'])->name('home');
Route::get('/courses', [App\Http\Controllers\CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/search', [SearchController::class, 'index'])->name('courses.search');
Route::get('/search/quick', [SearchController::class, 'quick'])->name('search.quick');
Route::get('/courses/{course:slug}', [App\Http\Controllers\CourseController::class, 'show'])->name('courses.show');
Route::get('/courses/{course}/stream-trailer', [App\Http\Controllers\CourseController::class, 'streamTrailer'])->name('courses.stream-trailer');

// Course Reviews
Route::post('/courses/{course}/reviews', [ReviewController::class, 'store'])->name('courses.reviews.store')->middleware('auth');

// Wishlist Routes
Route::post('/wishlist/{course}/add', [WishlistController::class, 'add'])->name('wishlist.add')->middleware('auth');
Route::delete('/wishlist/{course}/remove', [WishlistController::class, 'remove'])->name('wishlist.remove')->middleware('auth');
Route::post('/wishlist/{course}/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle')->middleware('auth');
Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index')->middleware('auth');

// Enrollment & Payment Routes
Route::middleware('auth')->group(function () {
    Route::post('/courses/{course}/enroll', [App\Http\Controllers\EnrollmentController::class, 'enroll'])->name('courses.enroll');
    Route::get('/payment/bkash/callback', [App\Http\Controllers\EnrollmentController::class, 'bkashCallback'])->name('payment.bkash.callback');
});

Route::get('/dashboard', function () {
    if (\Illuminate\Support\Facades\Auth::check()) {
        $user = \Illuminate\Support\Facades\Auth::user();
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === 'instructor') {
            return redirect()->route('instructor.dashboard');
        }

        $enrolledCourses = App\Models\Enrollment::where('user_id', $user->id)
            ->with(['course.instructor', 'course.category', 'course.sections.lessons'])
            ->get()
            ->map(function ($enrollment) use ($user) {
                $totalLessons = 0;
                $completedLessons = 0;
                
                foreach ($enrollment->course->sections as $section) {
                    $totalLessons += $section->lessons->count();
                    // Check progress for each lesson for this user
                    $lessonIds = $section->lessons->pluck('id');
                    $completedLessons += App\Models\LessonProgress::where('user_id', $user->id)
                        ->whereIn('lesson_id', $lessonIds)
                        ->where('is_completed', true)
                        ->count();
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

    // Enrollment & Payment Callback
    Route::post('/courses/{course}/enroll', [App\Http\Controllers\EnrollmentController::class, 'enroll'])->name('courses.enroll');
    Route::get('/payment/bkash/callback', [App\Http\Controllers\EnrollmentController::class, 'bkashCallback'])->name('payment.bkash.callback');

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
    Route::post('/categories/reorder', [App\Http\Controllers\Admin\CategoryController::class, 'reorder'])->name('categories.reorder');
    Route::resource('categories', App\Http\Controllers\Admin\CategoryController::class);
    
    // Reviews Management
    Route::get('/reviews', [App\Http\Controllers\Admin\ReviewController::class, 'index'])->name('reviews.index');
    Route::patch('/reviews/{review}/approve', [App\Http\Controllers\Admin\ReviewController::class, 'approve'])->name('reviews.approve');
    Route::patch('/reviews/{review}/reject', [App\Http\Controllers\Admin\ReviewController::class, 'reject'])->name('reviews.reject');
    Route::delete('/reviews/{review}', [App\Http\Controllers\Admin\ReviewController::class, 'destroy'])->name('reviews.destroy');
    
    // Announcements Management
    Route::get('/announcements', [App\Http\Controllers\Admin\AnnouncementController::class, 'index'])->name('announcements.index');
    Route::get('/announcements/create', [App\Http\Controllers\Admin\AnnouncementController::class, 'create'])->name('announcements.create');
    Route::post('/announcements', [App\Http\Controllers\Admin\AnnouncementController::class, 'store'])->name('announcements.store');
    Route::get('/announcements/{announcement}/edit', [App\Http\Controllers\Admin\AnnouncementController::class, 'edit'])->name('announcements.edit');
    Route::put('/announcements/{announcement}', [App\Http\Controllers\Admin\AnnouncementController::class, 'update'])->name('announcements.update');
    Route::delete('/announcements/{announcement}', [App\Http\Controllers\Admin\AnnouncementController::class, 'destroy'])->name('announcements.destroy');
    Route::patch('/announcements/{announcement}/toggle', [App\Http\Controllers\Admin\AnnouncementController::class, 'togglePublish'])->name('announcements.toggle');
    
    // Quiz Management
    Route::get('/quizzes', [App\Http\Controllers\Admin\QuizController::class, 'index'])->name('quizzes.index');
    Route::get('/quizzes/{quiz}/edit', [App\Http\Controllers\Admin\QuizController::class, 'edit'])->name('quizzes.edit');
    Route::put('/quizzes/{quiz}', [App\Http\Controllers\Admin\QuizController::class, 'update'])->name('quizzes.update');
    Route::delete('/quizzes/{quiz}', [App\Http\Controllers\Admin\QuizController::class, 'destroy'])->name('quizzes.destroy');
    Route::patch('/quizzes/{quiz}/publish', [App\Http\Controllers\Admin\QuizController::class, 'publish'])->name('quizzes.publish');
    Route::patch('/quizzes/{quiz}/unpublish', [App\Http\Controllers\Admin\QuizController::class, 'unpublish'])->name('quizzes.unpublish');
    
    // Enrollments Management
    Route::get('/enrollments', [App\Http\Controllers\Admin\EnrollmentController::class, 'index'])->name('enrollments.index');
    Route::get('/enrollments/{enrollment}', [App\Http\Controllers\Admin\EnrollmentController::class, 'show'])->name('enrollments.show');
    Route::delete('/enrollments/{enrollment}', [App\Http\Controllers\Admin\EnrollmentController::class, 'destroy'])->name('enrollments.destroy');
    Route::get('/enrollments/revenue', [App\Http\Controllers\Admin\EnrollmentController::class, 'revenue'])->name('enrollments.revenue');

    // Course Status & Featured
    Route::patch('/courses/{course}/status', [App\Http\Controllers\Admin\CourseController::class, 'updateStatus'])->name('courses.status');
    Route::patch('/courses/{course}/featured', [App\Http\Controllers\Admin\CourseController::class, 'toggleFeatured'])->name('courses.featured');
    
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

// Instructor Routes
Route::middleware(['auth', 'role:instructor,admin'])->prefix('instructor')->name('instructor.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Instructor\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('courses', App\Http\Controllers\Instructor\CourseController::class);
    Route::post('/courses/{course}/submit', [App\Http\Controllers\Instructor\CourseController::class, 'submitForReview'])->name('courses.submit');
    
    // Curriculum Builder for Instructors (Using Admin Controllers but with Policy checks)
    Route::get('/courses/{course}/curriculum', [App\Http\Controllers\Admin\CourseController::class, 'curriculum'])->name('courses.curriculum');
    Route::post('/courses/{course}/sections', [App\Http\Controllers\Admin\SectionController::class, 'store'])->name('courses.sections.store');
    Route::put('/courses/{course}/sections/{section}', [App\Http\Controllers\Admin\SectionController::class, 'update'])->name('courses.sections.update');
    Route::delete('/courses/{course}/sections/{section}', [App\Http\Controllers\Admin\SectionController::class, 'destroy'])->name('courses.sections.destroy');
    Route::post('/courses/{course}/sections/reorder', [App\Http\Controllers\Admin\SectionController::class, 'reorder'])->name('courses.sections.reorder');
    
    Route::post('/courses/{course}/sections/{section}/lessons', [App\Http\Controllers\Admin\LessonController::class, 'store'])->name('courses.sections.lessons.store');
    Route::put('/courses/{course}/sections/{section}/lessons/{lesson}', [App\Http\Controllers\Admin\LessonController::class, 'update'])->name('courses.sections.lessons.update');
    Route::delete('/courses/{course}/sections/{section}/lessons/{lesson}', [App\Http\Controllers\Admin\LessonController::class, 'destroy'])->name('courses.sections.lessons.destroy');
    Route::post('/courses/{course}/sections/{section}/lessons/reorder', [App\Http\Controllers\Admin\LessonController::class, 'reorder'])->name('courses.sections.lessons.reorder');
});

Route::middleware('auth')->group(function () {
    // Other auth routes if any
});

require __DIR__.'/auth.php';
