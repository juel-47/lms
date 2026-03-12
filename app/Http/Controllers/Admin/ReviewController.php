<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Display all reviews
     */
    public function index(Request $request)
    {
        $reviews = Review::query()
            ->with(['user', 'course'])
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($request->search, function ($query, $search) {
                $query->whereHas('course', function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%");
                })
                ->orWhereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return inertia('Admin/Reviews/Index', [
            'reviews' => $reviews,
            'filters' => $request->only(['status', 'search']),
        ]);
    }

    /**
     * Approve a review
     */
    public function approve(Review $review)
    {
        $review->update(['status' => 'approved']);
        
        // Update course rating
        $course = $review->course;
        $avgRating = Review::where('course_id', $course->id)
            ->where('status', 'approved')
            ->avg('rating') ?? 0;
        
        $course->update([
            'rating' => round($avgRating, 1),
            'review_count' => Review::where('course_id', $course->id)
                ->where('status', 'approved')
                ->count(),
        ]);

        return back()->with('success', 'Review approved successfully!');
    }

    /**
     * Reject a review
     */
    public function reject(Review $review)
    {
        $review->update(['status' => 'rejected']);
        
        // Update course rating
        $course = $review->course;
        $avgRating = Review::where('course_id', $course->id)
            ->where('status', 'approved')
            ->avg('rating') ?? 0;
        
        $course->update([
            'rating' => round($avgRating, 1),
            'review_count' => Review::where('course_id', $course->id)
                ->where('status', 'approved')
                ->count(),
        ]);

        return back()->with('success', 'Review rejected!');
    }

    /**
     * Delete a review
     */
    public function destroy(Review $review)
    {
        $course = $review->course;
        $review->delete();

        // Update course rating
        $avgRating = Review::where('course_id', $course->id)
            ->where('status', 'approved')
            ->avg('rating') ?? 0;
        
        $course->update([
            'rating' => round($avgRating, 1),
            'review_count' => Review::where('course_id', $course->id)
                ->where('status', 'approved')
                ->count(),
        ]);

        return back()->with('success', 'Review deleted!');
    }
}
