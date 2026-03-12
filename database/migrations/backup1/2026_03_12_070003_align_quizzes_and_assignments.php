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
        // 1. Quizzes Patch
        Schema::table('quizzes', function (Blueprint $table) {
            if (Schema::hasColumn('quizzes', 'passing_score') && !Schema::hasColumn('quizzes', 'pass_percentage')) {
                $table->renameColumn('passing_score', 'pass_percentage');
            }
            if (Schema::hasColumn('quizzes', 'time_limit') && !Schema::hasColumn('quizzes', 'time_limit_minutes')) {
                $table->renameColumn('time_limit', 'time_limit_minutes');
            }
            if (!Schema::hasColumn('quizzes', 'max_attempts')) {
                $table->integer('max_attempts')->default(3)->after('time_limit_minutes');
            }
            if (!Schema::hasColumn('quizzes', 'shuffle_questions')) {
                $table->boolean('shuffle_questions')->default(false)->after('max_attempts');
            }
            if (!Schema::hasColumn('quizzes', 'show_answers')) {
                $table->boolean('show_answers')->default(true)->after('shuffle_questions');
            }
            
            // Cleanup extra columns
            if (Schema::hasColumn('quizzes', 'pass_score')) {
                $table->dropColumn('pass_score');
            }
            if (Schema::hasColumn('quizzes', 'is_published')) {
                $table->dropColumn('is_published');
            }
        });

        // 2. Quiz Questions Patch & Options Table
        Schema::table('quiz_questions', function (Blueprint $table) {
            $table->enum('type', ['single', 'multiple', 'true_false'])->default('single')->change();
            if (Schema::hasColumn('quiz_questions', 'points') && !Schema::hasColumn('quiz_questions', 'marks')) {
                $table->renameColumn('points', 'marks');
            }
            // We will drop 'options' and 'correct_answer' after migrating data to quiz_options if possible, 
            // but for now let's just add the table and let the user decide.
        });

        Schema::create('quiz_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_id')->constrained('quiz_questions')->onDelete('cascade');
            $table->text('option_text');
            $table->boolean('is_correct')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // 3. Quiz Attempts Patch
        Schema::table('quiz_attempts', function (Blueprint $table) {
            if (!Schema::hasColumn('quiz_attempts', 'total_marks')) {
                $table->decimal('total_marks', 8, 2)->default(0)->after('score');
            }
            if (Schema::hasColumn('quiz_attempts', 'passed') && !Schema::hasColumn('quiz_attempts', 'is_passed')) {
                $table->renameColumn('passed', 'is_passed');
            }
            if (Schema::hasColumn('quiz_attempts', 'time_spent') && !Schema::hasColumn('quiz_attempts', 'time_taken_seconds')) {
                $table->renameColumn('time_spent', 'time_taken_seconds');
            }
            if (!Schema::hasColumn('quiz_attempts', 'attempt_number')) {
                $table->integer('attempt_number')->default(1)->after('time_taken_seconds');
            }
            if (!Schema::hasColumn('quiz_attempts', 'submitted_at')) {
                $table->timestamp('submitted_at')->nullable()->after('attempt_number');
            }
            
            if (Schema::hasColumn('quiz_attempts', 'started_at')) {
                $table->dropColumn('started_at');
            }
        });

        // 4. Assignments
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lesson_id')->constrained('lessons')->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->longText('instructions')->nullable();
            $table->integer('max_score')->default(100);
            $table->integer('pass_score')->default(50);
            $table->timestamp('deadline')->nullable();
            $table->boolean('allow_late_submission')->default(true);
            $table->timestamps();
        });

        Schema::create('assignment_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assignment_id')->constrained('assignments')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->longText('submission_text')->nullable();
            $table->string('file_path')->nullable();
            $table->decimal('score', 8, 2)->nullable();
            $table->text('feedback')->nullable();
            $table->enum('status', ['pending', 'reviewed', 'passed', 'failed'])->default('pending');
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assignment_submissions');
        Schema::dropIfExists('assignments');
        Schema::dropIfExists('quiz_options');
    }
};
