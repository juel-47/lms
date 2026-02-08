<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CartController extends Controller
{
    /**
     * Display the cart page.
     */
    public function index()
    {
        $cart = session()->get('cart', []);
        $courseIds = array_keys($cart);
        
        $courses = Course::whereIn('id', $courseIds)->get();
        $total = $courses->sum('price');

        return Inertia::render('Student/Cart', [
            'cartItems' => $courses,
            'total' => $total,
        ]);
    }

    /**
     * Add a course to the cart.
     */
    public function add(Request $request, Course $course)
    {
        $cart = session()->get('cart', []);

        // Add to cart if not already present
        if (!isset($cart[$course->id])) {
            $cart[$course->id] = [
                'name' => $course->title,
                'price' => $course->price,
                'thumbnail' => $course->thumbnail,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Course added to cart!');
    }

    /**
     * Remove a course from the cart.
     */
    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Course removed from cart.');
    }
}
