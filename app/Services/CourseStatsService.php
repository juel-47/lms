<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Support\Facades\DB;

class CourseStatsService
{
    /**
     * Recalculate statistics for a specific course.
     */
    public function getStats(Course $course): array
    {
        $stats = DB::table('lessons')
            ->join('sections', 'lessons.section_id', '=', 'sections.id')
            ->where('sections.course_id', $course->id)
            ->select(
                DB::raw('count(*) as total_lessons'),
                DB::raw('sum(duration) as total_duration')
            )
            ->first();

        $studentCount = Enrollment::where('course_id', $course->id)->count();

        return [
            'total_lessons' => $stats->total_lessons ?? 0,
            'total_duration' => $stats->total_duration ?? 0,
            'student_count' => $studentCount,
            'rating' => $course->rating,
            'review_count' => $course->review_count,
        ];
    }

    /**
     * Sync course metrics if columns exist or for caching.
     */
    public function syncCourseMetrics(Course $course): void
    {
        // This can be expanded if we add cache columns to the courses table
        $course->update([
            'rating' => $course->reviews()->where('status', 'approved')->avg('rating') ?? 0,
            'review_count' => $course->reviews()->where('status', 'approved')->count(),
        ]);
    }
}
