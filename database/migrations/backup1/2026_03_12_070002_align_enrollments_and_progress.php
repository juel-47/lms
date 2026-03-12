<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Enrollments Patch
        Schema::table('enrollments', function (Blueprint $table) {
            if (!Schema::hasColumn('enrollments', 'enrolled_at')) {
                $table->timestamp('enrolled_at')->nullable()->after('course_id');
            }
            if (!Schema::hasColumn('enrollments', 'progress_percent')) {
                $table->decimal('progress_percent', 5, 2)->default(0)->after('completed_at');
            }
            if (!Schema::hasColumn('enrollments', 'last_accessed_at')) {
                $table->timestamp('last_accessed_at')->nullable()->after('progress_percent');
            }
            if (!Schema::hasColumn('enrollments', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('last_accessed_at');
            }
            if (!Schema::hasColumn('enrollments', 'certificate_issued')) {
                $table->boolean('certificate_issued')->default(false)->after('is_active');
            }
            if (!Schema::hasColumn('enrollments', 'is_gifted')) {
                $table->boolean('is_gifted')->default(false)->after('certificate_issued');
            }
            if (!Schema::hasColumn('enrollments', 'gifted_by')) {
                $table->foreignId('gifted_by')->nullable()->constrained('users')->onDelete('set null')->after('is_gifted');
            }
        });

        // Set enrolled_at for existing records - wrapped in a generic check to avoid failure if column isn't ready
        try {
            DB::statement('UPDATE enrollments SET enrolled_at = created_at WHERE enrolled_at IS NULL');
        } catch (\Exception $e) {
            // Log or ignore if it fails - can be fixed in a separate seeder if needed
        }

        // 2. Lesson Progress Patch
        Schema::table('lesson_progress', function (Blueprint $table) {
            if (!Schema::hasColumn('lesson_progress', 'enrollment_id')) {
                $table->foreignId('enrollment_id')->nullable()->after('id')->constrained('enrollments')->onDelete('cascade');
            }
            if (!Schema::hasColumn('lesson_progress', 'watched_percent')) {
                $table->decimal('watched_percent', 5, 2)->default(0)->after('is_completed');
            }
            if (!Schema::hasColumn('lesson_progress', 'watch_duration_seconds')) {
                $table->integer('watch_duration_seconds')->default(0)->after('watched_percent');
            }
            if (!Schema::hasColumn('lesson_progress', 'completed_at')) {
                $table->timestamp('completed_at')->nullable()->after('watch_duration_seconds');
            }
        });

        // Data Migration: Link existing progress to enrollments
        try {
            DB::statement('UPDATE lesson_progress lp 
                           JOIN enrollments e ON lp.user_id = e.user_id 
                           JOIN lessons l ON lp.lesson_id = l.id
                           JOIN sections s ON l.section_id = s.id
                           SET lp.enrollment_id = e.id
                           WHERE e.course_id = s.course_id');
        } catch (\Exception $e) {
            // Ignore if it fails during initial migration
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // ... reversals ...
    }
};
