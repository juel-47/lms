<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
    /**
     * Start a quiz
     */
    public function start(Request $request, $courseSlug, $lessonSlug)
    {
        $lesson = Lesson::where('slug', $lessonSlug)
            ->with('quiz.questions')
            ->firstOrFail();

        if (!$lesson->quiz) {
            return redirect()->back()->with('error', 'No quiz found for this lesson.');
        }

        $quiz = $lesson->quiz;

        // Check if user is enrolled
        $enrollment = \App\Models\Enrollment::where('user_id', Auth::id())
            ->where('course_id', $lesson->section->course_id)
            ->first();

        if (!$enrollment) {
            return redirect()->route('courses.show', $courseSlug)
                ->with('error', 'You need to enroll in this course to take the quiz.');
        }

        // Get previous attempts
        $attempts = QuizAttempt::where('user_id', Auth::id())
            ->where('quiz_id', $quiz->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return inertia('Student/Quiz', [
            'course' => $lesson->section->course,
            'lesson' => $lesson,
            'quiz' => $quiz,
            'attempts' => $attempts,
        ]);
    }

    /**
     * Submit quiz answers
     */
    public function submit(Request $request, $courseSlug, $lessonSlug)
    {
        $lesson = Lesson::where('slug', $lessonSlug)
            ->with('quiz.questions')
            ->firstOrFail();

        $quiz = $lesson->quiz;

        $validated = $request->validate([
            'answers' => 'required|array',
            'time_spent' => 'required|integer',
        ]);

        $questions = $quiz->questions;
        $answers = $validated['answers'];
        
        $totalPoints = 0;
        $earnedPoints = 0;
        $correctAnswers = [];

        foreach ($questions as $question) {
            $totalPoints += $question->points;
            $userAnswer = $answers[$question->id] ?? null;
            
            $isCorrect = false;
            if ($userAnswer) {
                if ($question->type === 'multiple_choice') {
                    $isCorrect = strtolower(trim($userAnswer)) === strtolower(trim($question->correct_answer));
                } elseif ($question->type === 'true_false') {
                    $isCorrect = strtolower(trim($userAnswer)) === strtolower(trim($question->correct_answer));
                } elseif ($question->type === 'short_answer') {
                    // For short answer, check if answer contains key words
                    $isCorrect = stripos(strtolower($question->correct_answer), strtolower($userAnswer)) !== false;
                }
            }

            if ($isCorrect) {
                $earnedPoints += $question->points;
            }

            $correctAnswers[$question->id] = [
                'user_answer' => $userAnswer,
                'correct_answer' => $question->correct_answer,
                'is_correct' => $isCorrect,
                'points' => $isCorrect ? $question->points : 0,
                'explanation' => $question->explanation,
            ];
        }

        $percentage = $totalPoints > 0 ? ($earnedPoints / $totalPoints) * 100 : 0;
        $passed = $percentage >= $quiz->passing_score;

        // Create attempt record
        $attempt = QuizAttempt::create([
            'user_id' => Auth::id(),
            'quiz_id' => $quiz->id,
            'lesson_id' => $lesson->id,
            'score' => $earnedPoints,
            'percentage' => $percentage,
            'passed' => $passed,
            'answers' => $correctAnswers,
            'time_spent' => $validated['time_spent'],
            'started_at' => now()->subSeconds($validated['time_spent']),
            'completed_at' => now(),
        ]);

        // If passed, mark lesson as completed
        if ($passed) {
            $progress = \App\Models\LessonProgress::updateOrCreate(
                [
                    'user_id' => Auth::id(),
                    'lesson_id' => $lesson->id,
                ],
                [
                    'is_completed' => true,
                    'completed_at' => now(),
                ]
            );
        }

        return inertia('Student/QuizResult', [
            'course' => $lesson->section->course,
            'lesson' => $lesson,
            'quiz' => $quiz,
            'attempt' => $attempt,
            'correctAnswers' => $correctAnswers,
        ]);
    }

    /**
     * Get quiz results
     */
    public function result($courseSlug, $lessonSlug, QuizAttempt $attempt)
    {
        $lesson = Lesson::where('slug', $lessonSlug)->firstOrFail();
        
        return inertia('Student/QuizResult', [
            'course' => $lesson->section->course,
            'lesson' => $lesson,
            'quiz' => $lesson->quiz,
            'attempt' => $attempt->load('quiz'),
            'correctAnswers' => $attempt->answers,
        ]);
    }
}
