<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of users.
     */
    public function index(Request $request)
    {
        $query = \App\Models\User::query();

        // Filter by role if provided
        if ($request->has('role') && $request->role !== 'all') {
            $query->where('role', $request->role);
        }

        $users = $query->withCount('enrollments')
            ->latest()
            ->paginate(15);

        return inertia('Admin/Users/Index', compact('users'));
    }

    /**
     * Update user role.
     */
    public function updateRole(Request $request, \App\Models\User $user)
    {
        $validated = $request->validate([
            'role' => 'required|in:student,instructor,admin',
        ]);

        $user->update($validated);

        return redirect()->back()
            ->with('success', 'User role updated successfully.');
    }
}
