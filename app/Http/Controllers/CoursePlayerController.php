<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\LessonProgress;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CoursePlayerController extends Controller
{
    public function index($courseSlug, $lessonSlug = null)
    {
        $course = Course::where('slug', $courseSlug)
            ->with(['instructor', 'sections.lessons.progress'])
            ->firstOrFail();

        // Check if user is enrolled
        $isEnrolled = auth()->user()->enrollments()->where('course_id', $course->id)->exists();
        if (!$isEnrolled) {
            return redirect()->route('courses.show', $course->slug)->with('error', 'You must be enrolled to access this course.');
        }

        // Find the current lesson
        $currentLesson = null;
        if ($lessonSlug) {
            $currentLesson = Lesson::where('slug', $lessonSlug)
                ->whereHas('section', function ($query) use ($course) {
                    $query->where('course_id', $course->id);
                })
                ->with('progress')
                ->first();
        }

        // If no lesson specified or invalid, default to the first lesson of the first section
        if (!$currentLesson) {
            $firstSection = $course->sections->sortBy('sort_order')->first();
            if ($firstSection) {
                $currentLesson = $firstSection->lessons->sortBy('sort_order')->first();
            }
        }

        // Total progress calculation
        $totalLessons = 0;
        $completedLessons = 0;
        foreach ($course->sections as $section) {
            $totalLessons += $section->lessons->count();
            $completedLessons += $section->lessons->where('progress.is_completed', true)->count();
        }
        $progressPercentage = $totalLessons > 0 ? round(($completedLessons / $totalLessons) * 100) : 0;

        return Inertia::render('Student/Learn', [
            'course' => $course,
            'currentLesson' => $currentLesson,
            'totalLessons' => $totalLessons,
            'completedLessons' => $completedLessons,
            'progressPercentage' => $progressPercentage,
        ]);
    }

    public function toggleComplete(Request $request, Lesson $lesson)
    {
        $progress = LessonProgress::firstOrCreate(
            ['user_id' => auth()->id(), 'lesson_id' => $lesson->id],
            ['is_completed' => false]
        );

        $progress->is_completed = !$progress->is_completed;
        if ($progress->is_completed) {
            $progress->last_watched_at = now();
        }
        $progress->save();

        return back()->with('success', $progress->is_completed ? 'Lesson marked as complete!' : 'Lesson marked as incomplete.');
    }
}
