<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class SectionController extends Controller
{
    /**
     * Store a newly created section.
     */
    public function store(Request $request, Course $course)
    {
        Gate::authorize('update', $course);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $validated['course_id'] = $course->id;
        $validated['sort_order'] = $course->sections()->max('sort_order') + 1;

        $section = Section::create($validated);

        return back()->with('success', 'Section created successfully.');
    }

    /**
     * Update the specified section.
     */
    public function update(Request $request, Course $course, Section $section)
    {
        Gate::authorize('update', $course);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $section->update($validated);

        return back()->with('success', 'Section updated successfully.');
    }

    /**
     * Remove the specified section.
     */
    public function destroy(Course $course, Section $section)
    {
        Gate::authorize('delete', $course);

        $section->delete();

        return back()->with('success', 'Section deleted successfully.');
    }

    /**
     * Reorder sections.
     */
    public function reorder(Request $request, Course $course)
    {
        Gate::authorize('update', $course);

        $validated = $request->validate([
            'sections' => 'required|array',
            'sections.*.id' => 'required|exists:sections,id',
            'sections.*.sort_order' => 'required|integer',
        ]);

        foreach ($validated['sections'] as $section) {
            Section::where('id', $section['id'])
                ->where('course_id', $course->id)
                ->update(['sort_order' => $section['sort_order']]);
        }

        return back()->with('success', 'Section order updated successfully.');
    }
}
