<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Course;
use Inertia\Inertia;

class CourseController extends Controller
{
    /**
     * Display the home page with a list of courses.
     */
    public function index()
    {
        $courses = Course::with(['instructor', 'category'])
            ->where('status', 'published')
            ->latest()
            ->paginate(12);

        return Inertia::render('Welcome', [
            'courses' => $courses,
            'canLogin' => \Illuminate\Support\Facades\Route::has('login'),
            'canRegister' => \Illuminate\Support\Facades\Route::has('register'),
        ]);
    }

    /**
     * Display the specified course details.
     */
    public function show($slug)
    {
        $course = Course::with(['instructor', 'category', 'sections.lessons' => function($query) {
            $query->orderBy('sort_order'); 
        }])
        ->where('slug', $slug)
        ->where('status', 'published')
        ->firstOrFail();

        // Check enrollment if logged in (optional, for UI state)
        $isEnrolled = false;
        if (auth('web')->check()) {
            $isEnrolled = $course->enrollments()->where('user_id', auth('web')->id())->exists();
        }

        return Inertia::render('Courses/Show', [
            'course' => $course,
            'isEnrolled' => $isEnrolled,
        ]);
    }

    /**
     * Stream course trailer video.
     */
    public function streamTrailer(Course $course)
    {
        if (!$course->preview_video || !\Illuminate\Support\Facades\Storage::disk('local')->exists($course->preview_video)) {
            abort(404, 'Trailer video not found');
        }

        $path = \Illuminate\Support\Facades\Storage::disk('local')->path($course->preview_video);
        
        return response()->file($path, [
            'Content-Type' => 'video/mp4',
            'Accept-Ranges' => 'bytes',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-cache, no-store, must-revalidate',
        ]);
    }
}
