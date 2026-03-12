<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /**
     * Store a new review
     */
    public function store(Request $request, Course $course)
    {
        $validated = $request->validate([
            'rating' => 'required|integer|between:1,5',
            'comment' => 'nullable|string|max:1000',
        ]);

        // Check if user has enrolled in the course
        $enrollment = Enrollment::where('user_id', Auth::id())
            ->where('course_id', $course->id)
            ->first();

        if (!$enrollment) {
            return back()->with('error', 'You must enroll in this course to leave a review.');
        }

        // Check if user already reviewed
        $existing = Review::where('user_id', Auth::id())
            ->where('course_id', $course->id)
            ->first();

        if ($existing) {
            return back()->with('error', 'You have already reviewed this course.');
        }

        Review::create([
            'user_id' => Auth::id(),
            'course_id' => $course->id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
            'status' => 'approved', // Auto-approve for now
        ]);

        // Update course rating
        $this->updateCourseRating($course);

        return back()->with('success', 'Thank you for your review!');
    }

    /**
     * Update a review
     */
    public function update(Request $request, Review $review)
    {
        if ($review->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'rating' => 'required|integer|between:1,5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $review->update($validated);

        // Update course rating
        $this->updateCourseRating($review->course);

        return back()->with('success', 'Review updated successfully!');
    }

    /**
     * Delete a review
     */
    public function destroy(Review $review)
    {
        $user = Auth::user();
        if ($review->user_id !== $user->id && $user->role !== 'admin') {
            abort(403);
        }

        $course = $review->course;
        $review->delete();

        // Update course rating
        $this->updateCourseRating($course);

        return back()->with('success', 'Review deleted successfully!');
    }

    /**
     * Update course average rating
     */
    protected function updateCourseRating(Course $course)
    {
        $avgRating = $course->reviews()->approved()->avg('rating') ?? 0;
        $reviewCount = $course->reviews()->approved()->count();

        $course->update([
            'rating' => round($avgRating, 1),
            'review_count' => $reviewCount,
        ]);
    }

    /**
     * Admin: Approve review
     */
    public function approve(Review $review)
    {
        $review->update(['status' => 'approved']);
        $this->updateCourseRating($review->course);

        return back()->with('success', 'Review approved!');
    }

    /**
     * Admin: Reject review
     */
    public function reject(Review $review)
    {
        $review->update(['status' => 'rejected']);
        
        return back()->with('success', 'Review rejected!');
    }
}
