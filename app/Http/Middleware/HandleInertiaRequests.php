<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $cart = $request->session()->get('cart', []);
        $cartItems = [];
        
        if (!empty($cart)) {
            $cartItems = \App\Models\Course::whereIn('id', array_keys($cart))->get(['id', 'title', 'price', 'thumbnail']);
        }

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user(),
            ],
            'cartCount' => count($cart),
            'cartItems' => $cartItems,
            'flash' => [
                'success' => $request->session()->get('success'),
                'error' => $request->session()->get('error'),
            ],
            'categories' => \App\Models\Category::whereNull('parent_id')
                ->with('subcategories.subcategories')
                ->get(),
        ];
    }
}
