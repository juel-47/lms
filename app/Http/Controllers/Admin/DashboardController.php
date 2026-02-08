<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_courses' => \App\Models\Course::count(),
            'published_courses' => \App\Models\Course::where('status', 'published')->count(),
            'pending_courses' => \App\Models\Course::where('status', 'pending')->count(),
            'total_users' => \App\Models\User::count(),
            'total_students' => \App\Models\User::where('role', 'student')->count(),
            'total_instructors' => \App\Models\User::where('role', 'instructor')->count(),
            'total_enrollments' => \App\Models\Enrollment::count(),
            'total_revenue' => \App\Models\Enrollment::sum('amount_paid'),
        ];

        return inertia('Admin/Dashboard', compact('stats'));
    }
}
