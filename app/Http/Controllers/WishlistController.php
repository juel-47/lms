<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    /**
     * Add course to wishlist
     */
    public function add(Course $course)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Please login first'], 401);
        }

        $existing = Wishlist::where('user_id', Auth::id())
            ->where('course_id', $course->id)
            ->first();

        if ($existing) {
            return response()->json(['message' => 'Already in wishlist']);
        }

        Wishlist::create([
            'user_id' => Auth::id(),
            'course_id' => $course->id,
        ]);

        return response()->json(['message' => 'Added to wishlist']);
    }

    /**
     * Remove course from wishlist
     */
    public function remove(Course $course)
    {
        Wishlist::where('user_id', Auth::id())
            ->where('course_id', $course->id)
            ->delete();

        return response()->json(['message' => 'Removed from wishlist']);
    }

    /**
     * Toggle wishlist status
     */
    public function toggle(Course $course)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Please login first'], 401);
        }

        $existing = Wishlist::where('user_id', Auth::id())
            ->where('course_id', $course->id)
            ->first();

        if ($existing) {
            $existing->delete();
            return response()->json(['added' => false, 'message' => 'Removed from wishlist']);
        }

        Wishlist::create([
            'user_id' => Auth::id(),
            'course_id' => $course->id,
        ]);

        return response()->json(['added' => true, 'message' => 'Added to wishlist']);
    }

    /**
     * Check if course is in wishlist
     */
    public function check(Course $course)
    {
        if (!Auth::check()) {
            return response()->json(['added' => false]);
        }

        $added = Wishlist::where('user_id', Auth::id())
            ->where('course_id', $course->id)
            ->exists();

        return response()->json(['added' => $added]);
    }

    /**
     * Get user's wishlist
     */
    public function index()
    {
        $wishlists = Wishlist::where('user_id', Auth::id())
            ->with('course.category', 'course.instructor')
            ->orderBy('created_at', 'desc')
            ->get();

        return inertia('Student/Wishlist', [
            'wishlists' => $wishlists,
        ]);
    }
}
