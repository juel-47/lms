<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $instructorId = auth()->id();

        $stats = [
            'total_courses' => Course::where('instructor_id', $instructorId)->count(),
            'total_students' => Enrollment::whereHas('course', function($q) use ($instructorId) {
                $q->where('instructor_id', $instructorId);
            })->count(),
            'total_earnings' => 0, // Placeholder for now
            'average_rating' => Course::where('instructor_id', $instructorId)->avg('rating') ?? 0,
        ];

        $recentEnrollments = Enrollment::whereHas('course', function($q) use ($instructorId) {
            $q->where('instructor_id', $instructorId);
        })
        ->with(['user', 'course'])
        ->latest()
        ->limit(5)
        ->get();

        $coursePerformance = Course::where('instructor_id', $instructorId)
            ->withCount('enrollments')
            ->orderBy('enrollments_count', 'desc')
            ->limit(5)
            ->get();

        return Inertia::render('Instructor/Dashboard', [
            'stats' => $stats,
            'recentEnrollments' => $recentEnrollments,
            'coursePerformance' => $coursePerformance
        ]);
    }
}
