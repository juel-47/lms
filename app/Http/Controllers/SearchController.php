<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    /**
     * Search and filter courses
     */
    public function index(Request $request)
    {
        $query = $request->get('q', '');
        $category = $request->get('category', '');
        $level = $request->get('level', '');
        $price = $request->get('price', '');
        $rating = $request->get('rating', '');
        $sort = $request->get('sort', 'newest');

        $courses = Course::query()
            ->with(['category', 'instructor'])
            ->when($query, function ($q) use ($query) {
                $q->where(function ($q2) use ($query) {
                    $q2->where('title', 'like', "%{$query}%")
                        ->orWhere('description', 'like', "%{$query}%")
                        ->orWhere('subtitle', 'like', "%{$query}%");
                });
            })
            ->when($category, function ($q) use ($category) {
                $q->whereHas('category', function ($q2) use ($category) {
                    $q2->where('slug', $category);
                });
            })
            ->when($level, function ($q) use ($level) {
                $q->where('level', $level);
            })
            ->when($price, function ($q) use ($price) {
                if ($price === 'free') {
                    $q->where('price', 0);
                } elseif ($price === 'paid') {
                    $q->where('price', '>', 0);
                } elseif ($price === 'discounted') {
                    $q->whereColumn('discounted_price', '<', 'price')
                        ->where('discounted_price', '>', 0);
                }
            })
            ->when($rating, function ($q) use ($rating) {
                $q->where('rating', '>=', $rating);
            })
            ->when($sort, function ($q) use ($sort) {
                switch ($sort) {
                    case 'newest':
                        $q->orderBy('created_at', 'desc');
                        break;
                    case 'oldest':
                        $q->orderBy('created_at', 'asc');
                        break;
                    case 'price_low':
                        $q->orderBy('discounted_price', 'asc');
                        break;
                    case 'price_high':
                        $q->orderBy('discounted_price', 'desc');
                        break;
                    case 'popular':
                        $q->orderBy('review_count', 'desc');
                        break;
                    case 'rating':
                        $q->orderBy('rating', 'desc');
                        break;
                    default:
                        $q->orderBy('created_at', 'desc');
                }
            })
            ->published()
            ->paginate(12);

        $categories = Category::whereNull('parent_id')
            ->with('subcategories')
            ->get();

        return inertia('Courses/Index', [
            'courses' => $courses,
            'categories' => $categories,
            'filters' => [
                'q' => $query,
                'category' => $category,
                'level' => $level,
                'price' => $price,
                'rating' => $rating,
                'sort' => $sort,
            ],
        ]);
    }

    /**
     * Quick search for autocomplete
     */
    public function quick(Request $request)
    {
        $query = $request->get('q', '');

        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $courses = Course::query()
            ->select('id', 'title', 'slug', 'thumbnail', 'price', 'discounted_price')
            ->where('title', 'like', "%{$query}%")
            ->published()
            ->limit(5)
            ->get();

        return response()->json($courses);
    }
}
