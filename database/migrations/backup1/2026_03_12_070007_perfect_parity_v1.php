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
        // 1. Final Refinement for Courses Table
        Schema::table('courses', function (Blueprint $table) {
            if (!Schema::hasColumn('courses', 'language')) {
                $table->string('language')->default('Bangla')->after('level');
            }
            if (!Schema::hasColumn('courses', 'is_free')) {
                $table->boolean('is_free')->default(false)->after('discount_price');
            }
            if (!Schema::hasColumn('courses', 'short_description')) {
                $table->string('short_description', 500)->nullable()->after('slug');
            }
            
            // Adjust enums for perfect parity
            DB::statement("ALTER TABLE courses MODIFY COLUMN level ENUM('beginner', 'intermediate', 'advanced', 'all_levels') DEFAULT 'beginner'");
            DB::statement("ALTER TABLE courses MODIFY COLUMN status ENUM('draft', 'review', 'published', 'rejected', 'archived') DEFAULT 'draft'");
        });

        // 2. Ensure SoftDeletes on all required tables
        $tables = ['users', 'courses', 'blog_posts', 'discussions'];
        foreach ($tables as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    if (!Schema::hasColumn($tableName, 'deleted_at')) {
                        $table->softDeletes();
                    }
                });
            }
        }

        // 3. Final alignment for Lessons
        Schema::table('lessons', function (Blueprint $table) {
            if (Schema::hasColumn('lessons', 'content')) {
                $table->longText('content')->nullable()->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No reversed needed for patch
    }
};
