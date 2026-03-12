<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Review;
use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_courses' => Course::count(),
            'published_courses' => Course::where('status', 'published')->count(),
            'pending_courses' => Course::where('status', 'pending')->count(),
            'total_users' => User::count(),
            'total_students' => User::where('role', 'student')->count(),
            'total_instructors' => User::where('role', 'instructor')->count(),
            'total_enrollments' => Enrollment::count(),
            'total_revenue' => Schema::hasTable('orders') ? Order::where('payment_status', 'paid')->sum('total_amount') : 0,
            // NEW STATS
            'total_reviews' => Schema::hasTable('reviews') ? Review::count() : 0,
            'pending_reviews' => Schema::hasTable('reviews') ? Review::where('status', 'pending')->count() : 0,
            'total_earnings' => Schema::hasTable('orders') ? Order::where('payment_status', 'paid')->sum('total_amount') * 0.8 : 0, // Example 80% instructor share if needed, or 0 for now
        ];

        // Recent enrollments
        $recentEnrollments = Enrollment::with(['user', 'course'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Recent reviews
        $recentReviews = Review::with(['user', 'course'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Top courses by enrollments
        $topCourses = Course::withCount('enrollments')
            ->orderBy('enrollments_count', 'desc')
            ->limit(5)
            ->get();

        // Monthly enrollments chart data
        $monthlyEnrollments = Enrollment::selectRaw(
                'MONTH(created_at) as month, COUNT(*) as count'
            )
            ->whereYear('created_at', now()->year)
            ->groupBy('month')
            ->pluck('count', 'month')
            ->toArray();

        return inertia('Admin/Dashboard', compact('stats', 'recentEnrollments', 'recentReviews', 'topCourses', 'monthlyEnrollments'));
    }
}
