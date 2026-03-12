<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnnouncementController extends Controller
{
    /**
     * Display all announcements
     */
    public function index(Request $request)
    {
        $announcements = Announcement::query()
            ->with(['user', 'course'])
            ->when($request->type, function ($query, $type) {
                $query->where('type', $type);
            })
            ->when($request->status, function ($query, $status) {
                $query->where('is_published', $status === 'published');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return inertia('Admin/Announcements/Index', [
            'announcements' => $announcements,
            'filters' => $request->only(['type', 'status']),
        ]);
    }

    /**
     * Show create form
     */
    public function create()
    {
        $courses = Course::where('status', 'published')
            ->orderBy('title')
            ->get();

        return inertia('Admin/Announcements/Create', [
            'courses' => $courses,
        ]);
    }

    /**
     * Store new announcement
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'type' => 'required|in:general,course,promotion',
            'course_id' => 'nullable|exists:courses,id',
            'is_published' => 'boolean',
        ]);

        $validated['user_id'] = Auth::id();
        
        if ($request->is_published) {
            $validated['published_at'] = now();
        }

        Announcement::create($validated);

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Announcement created successfully!');
    }

    /**
     * Show edit form
     */
    public function edit(Announcement $announcement)
    {
        $courses = Course::where('status', 'published')
            ->orderBy('title')
            ->get();

        return inertia('Admin/Announcements/Edit', [
            'announcement' => $announcement,
            'courses' => $courses,
        ]);
    }

    /**
     * Update announcement
     */
    public function update(Request $request, Announcement $announcement)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'type' => 'required|in:general,course,promotion',
            'course_id' => 'nullable|exists:courses,id',
            'is_published' => 'boolean',
        ]);

        if ($request->is_published && !$announcement->is_published) {
            $validated['published_at'] = now();
        } elseif (!$request->is_published) {
            $validated['published_at'] = null;
        }

        $announcement->update($validated);

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Announcement updated successfully!');
    }

    /**
     * Delete announcement
     */
    public function destroy(Announcement $announcement)
    {
        $announcement->delete();

        return back()->with('success', 'Announcement deleted!');
    }

    /**
     * Toggle publish status
     */
    public function togglePublish(Announcement $announcement)
    {
        $announcement->update([
            'is_published' => !$announcement->is_published,
            'published_at' => !$announcement->is_published ? now() : null,
        ]);

        $status = $announcement->is_published ? 'published' : 'unpublished';
        
        return back()->with('success', "Announcement {$status}!");
    }
}
