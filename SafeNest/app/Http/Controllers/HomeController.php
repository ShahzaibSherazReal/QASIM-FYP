<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Recommendation;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $featured = Cache::remember('home:featured_products', now()->addMinutes(10), fn () => Product::query()
            ->with(['category', 'images'])
            ->where('is_active', true)
            ->where('is_featured', true)
            ->latest()
            ->take(6)
            ->get());

        $categories = Cache::remember('home:categories', now()->addMinutes(30), fn () => Category::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->take(6)
            ->get());
        $recommended = collect();
        if (auth()->check()) {
            $recommended = Cache::remember('home:recommended:'.auth()->id(), now()->addMinutes(5), fn () => Recommendation::query()
                ->where('user_id', auth()->id())
                ->with('product.category', 'product.images')
                ->orderByDesc('relevance_score')
                ->take(6)
                ->get()
                ->pluck('product')
                ->filter());
        }

        return view('welcome', compact('featured', 'categories', 'recommended'));
    }
}
