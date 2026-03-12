<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EnrollmentController extends Controller
{
    /**
     * Display all enrollments
     */
    public function index(Request $request)
    {
        $enrollments = Enrollment::query()
            ->with(['user', 'course.instructor'])
            ->when($request->course_id, function ($query, $courseId) {
                $query->where('course_id', $courseId);
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($request->date_from, function ($query, $dateFrom) {
                $query->whereDate('created_at', '>=', $dateFrom);
            })
            ->when($request->date_to, function ($query, $dateTo) {
                $query->whereDate('created_at', '<=', $dateTo);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $courses = Course::orderBy('title')->get();

        // Stats
        $stats = [
            'total_enrollments' => Enrollment::count(),
            'total_revenue' => Enrollment::sum('amount_paid'),
            'this_month' => Enrollment::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
            'this_month_revenue' => Enrollment::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('amount_paid'),
        ];

        return inertia('Admin/Enrollments/Index', [
            'enrollments' => $enrollments,
            'courses' => $courses,
            'stats' => $stats,
            'filters' => $request->only(['course_id', 'status', 'date_from', 'date_to']),
        ]);
    }

    /**
     * Show enrollment details
     */
    public function show(Enrollment $enrollment)
    {
        $enrollment->load(['user', 'course.instructor', 'course.sections.lessons']);

        return inertia('Admin/Enrollments/Show', [
            'enrollment' => $enrollment,
        ]);
    }

    /**
     * Delete enrollment (refund)
     */
    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();

        return back()->with('success', 'Enrollment cancelled successfully!');
    }

    /**
     * Revenue Analytics
     */
    public function revenue(Request $request)
    {
        $period = $request->get('period', 'month'); // day, week, month, year

        $revenueData = [];
        
        if ($period === 'day') {
            // Last 30 days daily revenue
            $data = Enrollment::selectRaw('DATE(created_at) as date, SUM(amount_paid) as total')
                ->whereDate('created_at', '>=', now()->subDays(30))
                ->groupBy('date')
                ->orderBy('date')
                ->get();
                
            foreach ($data as $item) {
                $revenueData[$item->date] = $item->total;
            }
        } elseif ($period === 'week') {
            // Last 12 weeks weekly revenue
            $data = Enrollment::selectRaw('YEARWEEK(created_at) as week, SUM(amount_paid) as total')
                ->whereDate('created_at', '>=', now()->subWeeks(12))
                ->groupBy('week')
                ->orderBy('week')
                ->get();
                
            foreach ($data as $item) {
                $revenueData[$item->week] = $item->total;
            }
        } elseif ($period === 'month') {
            // Last 12 months monthly revenue
            $data = Enrollment::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, SUM(amount_paid) as total')
                ->whereDate('created_at', '>=', now()->subMonths(12))
                ->groupBy('month')
                ->orderBy('month')
                ->get();
                
            foreach ($data as $item) {
                $revenueData[$item->month] = $item->total;
            }
        } else {
            // Yearly
            $data = Enrollment::selectRaw('YEAR(created_at) as year, SUM(amount_paid) as total')
                ->groupBy('year')
                ->orderBy('year')
                ->get();
                
            foreach ($data as $item) {
                $revenueData[$item->year] = $item->total;
            }
        }

        // Top courses by revenue
        $topCoursesByRevenue = Course::select('courses.*')
            ->join('enrollments', 'courses.id', '=', 'enrollments.course_id')
            ->selectRaw('SUM(enrollments.amount_paid) as total_revenue, COUNT(*) as enrollment_count')
            ->groupBy('courses.id')
            ->orderByDesc('total_revenue')
            ->limit(10)
            ->get();

        // Top instructors
        $topInstructors = User::select('users.*')
            ->join('courses', 'users.id', '=', 'courses.instructor_id')
            ->join('enrollments', 'courses.id', '=', 'enrollments.course_id')
            ->selectRaw('SUM(enrollments.instructor_revenue) as total_earnings, COUNT(*) as student_count')
            ->groupBy('users.id')
            ->orderByDesc('total_earnings')
            ->limit(10)
            ->get();

        return inertia('Admin/Enrollments/Revenue', [
            'revenueData' => $revenueData,
            'period' => $period,
            'topCoursesByRevenue' => $topCoursesByRevenue,
            'topInstructors' => $topInstructors,
        ]);
    }
}
