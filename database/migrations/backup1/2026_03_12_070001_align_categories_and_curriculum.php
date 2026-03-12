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
        // 1. Categories Patch
        Schema::table('categories', function (Blueprint $table) {
            if (!Schema::hasColumn('categories', 'description')) {
                $table->text('description')->nullable()->after('slug');
            }
            if (!Schema::hasColumn('categories', 'color')) {
                $table->string('color')->nullable()->after('icon');
            }
            if (!Schema::hasColumn('categories', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('sort_order');
            }
        });

        // 2. Tags & Pivot
        Schema::create('tags', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();
        });

        Schema::create('course_tag', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');
            $table->foreignId('tag_id')->constrained('tags')->onDelete('cascade');
            $table->timestamps();
        });

        // 3. Courses Patch
        Schema::table('courses', function (Blueprint $table) {
            // Rename columns to match plan
            if (Schema::hasColumn('courses', 'subtitle') && !Schema::hasColumn('courses', 'short_description')) {
                $table->renameColumn('subtitle', 'short_description');
            }
            if (Schema::hasColumn('courses', 'discounted_price') && !Schema::hasColumn('courses', 'discount_price')) {
                $table->renameColumn('discounted_price', 'discount_price');
            }
            if (Schema::hasColumn('courses', 'rating') && !Schema::hasColumn('courses', 'average_rating')) {
                $table->renameColumn('rating', 'average_rating');
            }
            if (Schema::hasColumn('courses', 'review_count') && !Schema::hasColumn('courses', 'total_reviews')) {
                $table->renameColumn('review_count', 'total_reviews');
            }

            // Add missing columns
            if (!Schema::hasColumn('courses', 'requirements')) {
                $table->json('requirements')->nullable()->after('status');
            }
            if (!Schema::hasColumn('courses', 'what_you_learn')) {
                $table->json('what_you_learn')->nullable()->after('requirements');
            }
            if (!Schema::hasColumn('courses', 'target_audience')) {
                $table->json('target_audience')->nullable()->after('what_you_learn');
            }
            if (!Schema::hasColumn('courses', 'total_lessons')) {
                $table->integer('total_lessons')->default(0)->after('target_audience');
            }
            if (!Schema::hasColumn('courses', 'total_duration_seconds')) {
                $table->integer('total_duration_seconds')->default(0)->after('total_lessons');
            }
            if (!Schema::hasColumn('courses', 'total_students')) {
                $table->integer('total_students')->default(0)->after('total_duration_seconds');
            }
            if (!Schema::hasColumn('courses', 'is_featured')) {
                $table->boolean('is_featured')->default(false)->after('total_reviews');
            }
            if (!Schema::hasColumn('courses', 'is_certificate_enabled')) {
                $table->boolean('is_certificate_enabled')->default(true)->after('is_featured');
            }
            if (!Schema::hasColumn('courses', 'published_at')) {
                $table->timestamp('published_at')->nullable()->after('is_certificate_enabled');
            }
            if (!Schema::hasColumn('courses', 'deleted_at')) {
                $table->softDeletes()->after('updated_at');
            }
            
            // Adjust types
            $table->longText('description')->nullable()->change();
            $table->decimal('average_rating', 3, 2)->default(0)->change();
        });

        // 4. Sections Patch
        Schema::table('sections', function (Blueprint $table) {
            if (!Schema::hasColumn('sections', 'description')) {
                $table->text('description')->nullable()->after('title');
            }
        });

        // 5. Lessons Patch
        Schema::table('lessons', function (Blueprint $table) {
            // Re-define type enum to match plan
            $table->enum('type', ['video', 'text', 'quiz', 'assignment', 'live'])->default('video')->change();
            
            if (Schema::hasColumn('lessons', 'duration') && !Schema::hasColumn('lessons', 'video_duration_seconds')) {
                $table->renameColumn('duration', 'video_duration_seconds');
            }
            if (!Schema::hasColumn('lessons', 'is_published')) {
                $table->boolean('is_published')->default(false)->after('is_preview');
            }
            if (!Schema::hasColumn('lessons', 'video_url')) {
                $table->string('video_url')->nullable()->after('content');
            }
        });

        // 6. Lesson Resources
        Schema::create('lesson_resources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lesson_id')->constrained('lessons')->onDelete('cascade');
            $table->string('title');
            $table->string('file_path');
            $table->string('file_type')->nullable();
            $table->bigInteger('file_size')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lesson_resources');
        // ... reversals ...
    }
};
