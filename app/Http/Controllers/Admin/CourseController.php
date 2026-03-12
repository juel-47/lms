<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use App\Services\CourseStatsService;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Course::with(['instructor', 'category']);

        if ($request->has('status')) {
            $query->where('status', $request->get('status'));
        }

        if ($request->has('category')) {
            $query->where('category_id', $request->get('category'));
        }

        if ($request->has('instructor')) {
            $query->where('instructor_id', $request->get('instructor'));
        }

        $courses = $query->latest()->paginate(15)->withQueryString();

        return inertia('Admin/Courses/Index', compact('courses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return inertia('Admin/Courses/Create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'level' => 'required|in:beginner,intermediate,expert,all',
            'category_id' => 'required|exists:categories,id',
            'thumbnail' => 'nullable|image|max:2048',
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        $validated['instructor_id'] = auth('web')->id();
        $validated['status'] = 'draft';

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        Course::create($validated);

        return redirect()->route('admin.courses.index')
            ->with('success', 'Course created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course)
    {
        $categories = Category::all();
        return inertia('Admin/Courses/Edit', compact('course', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Course $course)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'level' => 'required|in:beginner,intermediate,expert,all',
            'status' => 'required|in:draft,pending,published,archived',
            'category_id' => 'required|exists:categories,id',
            'thumbnail' => 'nullable|image|max:2048',
        ]);

        $validated['slug'] = Str::slug($validated['title']);

        // Only update thumbnail if a new file is uploaded
        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        } else {
            // Remove thumbnail from validated data to prevent overwriting with null
            unset($validated['thumbnail']);
        }

        $course->update($validated);

        return redirect()->route('admin.courses.index')
            ->with('success', 'Course updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()->route('admin.courses.index')
            ->with('success', 'Course deleted successfully.');
    }

    /**
     * Show curriculum builder for the course.
     */
    public function curriculum(Course $course)
    {
        Gate::authorize('update', $course);

        $course->load(['sections.lessons' => function ($query) {
            $query->orderBy('sort_order');
        }]);

        return inertia('Admin/Courses/Curriculum', [
            'course' => $course,
        ]);
    }

    /**
     * Update course status (published, archived, etc.)
     */
    public function updateStatus(Request $request, Course $course)
    {
        $validated = $request->validate([
            'status' => 'required|in:draft,pending,published,archived',
        ]);

        $course->update($validated);

        return redirect()->back()->with('success', 'Course status updated to ' . $validated['status']);
    }

    /**
     * Toggle featured status of the course.
     */
    public function toggleFeatured(Course $course)
    {
        // Assuming we have a 'is_featured' column. Let's check.
        // If not, we might need a migration. Let's assume for now.
        if (isset($course->is_featured)) {
             $course->update(['is_featured' => !$course->is_featured]);
             return redirect()->back()->with('success', 'Featured status updated.');
        }
        
        return redirect()->back()->with('error', 'Featured functionality not available yet.');
    }
}
