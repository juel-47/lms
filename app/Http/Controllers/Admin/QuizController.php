<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    /**
     * List all quizzes
     */
    public function index(Request $request)
    {
        $quizzes = Quiz::with(['course', 'questions'])
            ->withCount(['questions', 'attempts'])
            ->when($request->search, function($query, $search) {
                $query->where('title', 'like', "%{$search}%");
            })
            ->when($request->course_id, function($query, $courseId) {
                $query->where('course_id', $courseId);
            })
            ->when($request->status, function($query, $status) {
                if ($status === 'published') {
                    $query->where('is_published', true);
                } else {
                    $query->where('is_published', false);
                }
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        $courses = Course::orderBy('title')->get();
        
        return inertia('Admin/Quizzes/Index', [
            'quizzes' => $quizzes,
            'courses' => $courses,
            'filters' => $request->only(['search', 'course_id', 'status']),
        ]);
    }

    /**
     * Show edit form
     */
    public function edit(Quiz $quiz)
    {
        $quiz->load(['course', 'questions']);
        $courses = Course::orderBy('title')->get();
        $lessons = Lesson::where('course_id', $quiz->course_id)->orderBy('title')->get();
        
        return inertia('Admin/Quizzes/Edit', [
            'quiz' => $quiz,
            'courses' => $courses,
            'lessons' => $lessons,
        ]);
    }

    /**
     * Update quiz (flat route)
     */
    public function update(Request $request, Quiz $quiz)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'course_id' => 'required|exists:courses,id',
            'lesson_id' => 'nullable|exists:lessons,id',
            'pass_score' => 'required|integer|min:0|max:100',
            'time_limit' => 'nullable|integer|min:1',
            'is_published' => 'boolean',
            'questions' => 'array',
            'questions.*.question' => 'required|string',
            'questions.*.options' => 'required|array|min:2',
            'questions.*.correct_answer' => 'required|integer',
        ]);

        $quiz->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'course_id' => $validated['course_id'],
            'lesson_id' => $validated['lesson_id'] ?? null,
            'pass_score' => $validated['pass_score'],
            'time_limit' => $validated['time_limit'] ?? null,
            'is_published' => $validated['is_published'] ?? false,
        ]);

        // Update questions if provided
        if (isset($validated['questions'])) {
            // Remove old questions
            $quiz->questions()->delete();
            
            // Add new questions
            foreach ($validated['questions'] as $index => $q) {
                QuizQuestion::create([
                    'quiz_id' => $quiz->id,
                    'question' => $q['question'],
                    'type' => 'multiple_choice',
                    'options' => json_encode($q['options']),
                    'correct_answer' => $q['correct_answer'],
                    'points' => 1,
                    'sort_order' => $index + 1,
                ]);
            }
        }

        return redirect()->route('admin.quizzes.index')->with('success', 'Quiz updated successfully!');
    }

    /**
     * Delete quiz
     */
    public function destroy(Quiz $quiz)
    {
        $quiz->delete();
        
        return redirect()->route('admin.quizzes.index')->with('success', 'Quiz deleted successfully!');
    }

    /**
     * Publish quiz
     */
    public function publish(Quiz $quiz)
    {
        $quiz->update(['is_published' => true]);
        return redirect()->route('admin.quizzes.index')->with('success', 'Quiz published successfully!');
    }

    /**
     * Unpublish quiz
     */
    public function unpublish(Quiz $quiz)
    {
        $quiz->update(['is_published' => false]);
        return redirect()->route('admin.quizzes.index')->with('success', 'Quiz unpublished successfully!');
    }

    /**
     * Create a new quiz for a lesson
     */
    public function store(Request $request, $course, $section, $lesson)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'passing_score' => 'required|integer|min:0|max:100',
            'time_limit' => 'nullable|integer|min:1',
            'is_active' => 'boolean',
        ]);

        $lesson = Lesson::where('slug', $lesson)->firstOrFail();
        
        $quiz = Quiz::create([
            'lesson_id' => $lesson->id,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'passing_score' => $validated['passing_score'],
            'time_limit' => $validated['time_limit'] ?? null,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return redirect()->back()->with('success', 'Quiz created successfully!');
    }

    /**
     * Update quiz
     */
    public function updateLessonQuiz(Request $request, $course, $section, $lesson, Quiz $quiz)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'passing_score' => 'required|integer|min:0|max:100',
            'time_limit' => 'nullable|integer|min:1',
            'is_active' => 'boolean',
        ]);

        $quiz->update($validated);

        return redirect()->back()->with('success', 'Quiz updated successfully!');
    }

    /**
     * Delete quiz
     */
    public function destroyLessonQuiz($course, $section, $lesson, Quiz $quiz)
    {
        $quiz->delete();
        
        return redirect()->back()->with('success', 'Quiz deleted successfully!');
    }

    /**
     * Add question to quiz
     */
    public function storeQuestion(Request $request, $course, $section, $lesson, Quiz $quiz)
    {
        $validated = $request->validate([
            'question' => 'required|string',
            'type' => 'required|in:multiple_choice,true_false,short_answer',
            'options' => 'required_if:type,multiple_choice|array',
            'correct_answer' => 'required|string',
            'points' => 'required|integer|min:1',
            'explanation' => 'nullable|string',
        ]);

        $question = QuizQuestion::create([
            'quiz_id' => $quiz->id,
            'question' => $validated['question'],
            'type' => $validated['type'],
            'options' => $validated['options'] ?? null,
            'correct_answer' => $validated['correct_answer'],
            'points' => $validated['points'],
            'sort_order' => $quiz->questions()->count() + 1,
            'explanation' => $validated['explanation'] ?? null,
        ]);

        return redirect()->back()->with('success', 'Question added successfully!');
    }

    /**
     * Update question
     */
    public function updateQuestion(Request $request, $course, $section, $lesson, Quiz $quiz, QuizQuestion $question)
    {
        $validated = $request->validate([
            'question' => 'required|string',
            'type' => 'required|in:multiple_choice,true_false,short_answer',
            'options' => 'required_if:type,multiple_choice|array',
            'correct_answer' => 'required|string',
            'points' => 'required|integer|min:1',
            'explanation' => 'nullable|string',
        ]);

        $question->update($validated);

        return redirect()->back()->with('success', 'Question updated successfully!');
    }

    /**
     * Delete question
     */
    public function destroyQuestion($course, $section, $lesson, Quiz $quiz, QuizQuestion $question)
    {
        $question->delete();
        
        return redirect()->back()->with('success', 'Question deleted successfully!');
    }

    /**
     * Reorder questions
     */
    public function reorderQuestions(Request $request, $course, $section, $lesson, Quiz $quiz)
    {
        $validated = $request->validate([
            'questions' => 'required|array',
            'questions.*.id' => 'required|exists:quiz_questions,id',
            'questions.*.sort_order' => 'required|integer',
        ]);

        foreach ($validated['questions'] as $item) {
            QuizQuestion::where('id', $item['id'])->update(['sort_order' => $item['sort_order']]);
        }

        return response()->json(['success' => true]);
    }
}
