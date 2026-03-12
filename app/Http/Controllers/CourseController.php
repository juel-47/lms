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
    public function index(Request $request)
    {
        $query = Course::with(['instructor', 'category'])
            ->where('status', 'published');

        // Search filter
        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('subtitle', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Category filter
        if ($request->has('category')) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->get('category'));
            });
        }

        // Level filter
        if ($request->has('level')) {
            $query->where('level', $request->get('level'));
        }

        // Price filter
        if ($request->has('price')) {
            if ($request->get('price') === 'free') {
                $query->where('price', 0);
            } elseif ($request->get('price') === 'paid') {
                $query->where('price', '>', 0);
            }
        }

        // Sorting
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'oldest':
                $query->oldest();
                break;
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'popular':
                $query->orderBy('rating', 'desc');
                break;
            default:
                $query->latest();
                break;
        }

        $courses = $query->paginate(12)->withQueryString();

        return Inertia::render('Welcome', [
            'courses' => $courses,
            'filters' => $request->only(['search', 'category', 'level', 'price', 'sort']),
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
