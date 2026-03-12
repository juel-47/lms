<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CertificateService
{
    /**
     * Generate certificate for completed course
     */
    public function generateCertificate(Enrollment $enrollment): string
    {
        $course = $enrollment->course;
        $user = $enrollment->user;
        
        // Generate unique certificate ID
        $certificateId = 'CERT-' . strtoupper(Str::random(10));
        
        // Store certificate data
        $certificateData = [
            'certificate_id' => $certificateId,
            'student_name' => $user->name,
            'course_name' => $course->title,
            'instructor_name' => $course->instructor->name,
            'completion_date' => $enrollment->completed_at->format('F d, Y'),
            'issue_date' => now()->format('F d, Y'),
            'course_duration' => $this->getCourseDuration($course),
            'verification_url' => route('certificate.verify', $certificateId),
        ];

        // Save to database
        DB::table('certificates')->insert([
            'enrollment_id' => $enrollment->id,
            'certificate_id' => $certificateId,
            'student_name' => $user->name,
            'course_name' => $course->title,
            'instructor_name' => $course->instructor->name,
            'completed_at' => $enrollment->completed_at,
            'issued_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $certificateId;
    }

    /**
     * Check if student completed the course (all lessons done)
     */
    public function isCourseCompleted(Enrollment $enrollment): bool
    {
        $course = $enrollment->course;
        
        // Get total lessons
        $totalLessons = 0;
        foreach ($course->sections as $section) {
            $totalLessons += $section->lessons->count();
        }

        if ($totalLessons === 0) {
            return false;
        }

        // Get completed lessons
        $completedLessons = DB::table('lesson_progress')
            ->where('user_id', $enrollment->user_id)
            ->where('is_completed', true)
            ->whereIn('lesson_id', $course->sections->pluck('lessons.*.id')->flatten())
            ->count();

        return $completedLessons >= $totalLessons;
    }

    /**
     * Verify certificate by ID
     */
    public function verifyCertificate(string $certificateId): ?array
    {
        $certificate = DB::table('certificates')
            ->where('certificate_id', $certificateId)
            ->first();

        if (!$certificate) {
            return null;
        }

        return [
            'valid' => true,
            'certificate_id' => $certificate->certificate_id,
            'student_name' => $certificate->student_name,
            'course_name' => $certificate->course_name,
            'instructor_name' => $certificate->instructor_name,
            'completed_at' => $certificate->completed_at,
            'issued_at' => $certificate->issued_at,
        ];
    }

    /**
     * Get course total duration
     */
    protected function getCourseDuration(Course $course): string
    {
        $totalSeconds = 0;
        
        foreach ($course->sections as $section) {
            foreach ($section->lessons as $lesson) {
                $totalSeconds += $lesson->duration ?? 0;
            }
        }

        $hours = floor($totalSeconds / 3600);
        $minutes = floor(($totalSeconds % 3600) / 60);

        if ($hours > 0) {
            return "{$hours} hours {$minutes} minutes";
        }
        
        return "{$minutes} minutes";
    }
}
