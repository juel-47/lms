<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Reviews Alignment
        Schema::table('reviews', function (Blueprint $table) {
            if (Schema::hasColumn('reviews', 'comment') && !Schema::hasColumn('reviews', 'review')) {
                $table->renameColumn('comment', 'review');
            }
            if (!Schema::hasColumn('reviews', 'instructor_reply')) {
                $table->text('instructor_reply')->nullable()->after('review');
            }
            // Adjust rating type
            $table->tinyInteger('rating')->change();
        });

        // 2. Announcements Alignment 
        Schema::table('announcements', function (Blueprint $table) {
            if (Schema::hasColumn('announcements', 'content') && !Schema::hasColumn('announcements', 'message')) {
                $table->renameColumn('content', 'message');
            }
            if (Schema::hasColumn('announcements', 'user_id') && !Schema::hasColumn('announcements', 'instructor_id')) {
                $table->renameColumn('user_id', 'instructor_id');
            }
            if (!Schema::hasColumn('announcements', 'target_audience')) {
                $table->enum('target_audience', ['all', 'students', 'instructors', 'course_students'])->default('all')->after('message');
            }
            if (!Schema::hasColumn('announcements', 'send_email')) {
                $table->boolean('send_email')->default(false)->after('target_audience');
            }
            // Cleanup type column if it exists and isn't needed
            if (Schema::hasColumn('announcements', 'type')) {
                $table->dropColumn('type');
            }
            if (Schema::hasColumn('announcements', 'is_published')) {
                $table->dropColumn('is_published');
            }
        });

        // 3. Certificates Alignment
        Schema::table('certificates', function (Blueprint $table) {
            if (Schema::hasColumn('certificates', 'certificate_id') && !Schema::hasColumn('certificates', 'certificate_number')) {
                $table->renameColumn('certificate_id', 'certificate_number');
            }
            if (!Schema::hasColumn('certificates', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('enrollment_id')->constrained('users')->onDelete('cascade');
            }
            if (!Schema::hasColumn('certificates', 'course_id')) {
                $table->foreignId('course_id')->nullable()->after('user_id')->constrained('courses')->onDelete('cascade');
            }
            if (!Schema::hasColumn('certificates', 'verification_url')) {
                $table->string('verification_url')->nullable()->after('certificate_number');
            }
            if (!Schema::hasColumn('certificates', 'file_path')) {
                $table->string('file_path')->nullable()->after('verification_url');
            }
            
            // Remove redundant fields
            if (Schema::hasColumn('certificates', 'student_name')) {
                $table->dropColumn(['student_name', 'course_name', 'instructor_name', 'completed_at']);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No down migration needed for patch
    }
};
