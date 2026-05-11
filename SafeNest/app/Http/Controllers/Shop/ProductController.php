<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\UserBrowsingHistory;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::query()
            ->with(['category', 'images'])
            ->where('is_active', true);

        if ($request->filled('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->string('category')));
        }

        if ($request->filled('q')) {
            $search = $request->string('q')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%')
                    ->orWhere('short_description', 'like', '%'.$search.'%');
            });
        }

        if ($request->filled('brand')) {
            $query->where('brand', $request->string('brand')->toString());
        }

        if ($request->filled('environment')) {
            $query->where('environment', $request->string('environment')->toString());
        }

        if ($request->filled('connectivity')) {
            $query->where('connectivity', $request->string('connectivity')->toString());
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', (float) $request->input('min_price'));
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', (float) $request->input('max_price'));
        }

        if ($request->filled('feature')) {
            $query->whereJsonContains('smart_features', $request->string('feature')->toString());
        }

        if ($request->filled('min_rating')) {
            $query->withAvg(['reviews as approved_reviews_avg_rating' => fn ($q) => $q->where('is_approved', true)], 'rating')
                ->having('approved_reviews_avg_rating', '>=', (float) $request->input('min_rating'));
        }

        $products = $query->orderByDesc('is_featured')->latest()->paginate(12)->withQueryString();

        $categoriesQuery = Category::query()
            ->where('is_active', true)
            ->whereHas('products', fn ($q) => $q->where('is_active', true))
            ->orderBy('sort_order');

        if ($request->filled('category_search')) {
            $search = $request->string('category_search')->toString();
            $categoriesQuery->where('name', 'like', '%'.$search.'%');
        }

        $categories = $categoriesQuery->get();
        $brands = Cache::remember('shop:active_brands', now()->addMinutes(30), fn () => Product::query()
            ->whereNotNull('brand')
            ->where('is_active', true)
            ->distinct()
            ->orderBy('brand')
            ->pluck('brand'));

        return view('shop.products.index', compact('products', 'categories', 'brands'));
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        $product->load([
            'category',
            'images',
            'reviews' => fn ($q) => $q->where('is_approved', true)->with('user')->latest()->take(10),
        ]);

        if (auth()->check()) {
            $history = UserBrowsingHistory::query()->firstOrNew([
                'user_id' => auth()->id(),
                'product_id' => $product->id,
                'ip_address' => request()->ip(),
            ]);
            $history->view_count = $history->exists ? $history->view_count + 1 : 1;
            $history->viewed_at = now();
            $history->save();
        }

        return view('shop.products.show', compact('product'));
    }

    public function ajaxSearch(Request $request): JsonResponse
    {
        $q = $request->string('q')->toString();

        if (mb_strlen($q) < 2) {
            return response()->json(['data' => []]);
        }

        $results = Product::query()
            ->select(['id', 'name', 'slug', 'price', 'short_description'])
            ->where('is_active', true)
            ->where(function ($query) use ($q) {
                $query->where('name', 'like', '%'.$q.'%')
                    ->orWhere('short_description', 'like', '%'.$q.'%')
                    ->orWhere('sku', 'like', '%'.$q.'%');
            })
            ->orderByDesc('is_featured')
            ->limit(8)
            ->get()
            ->map(fn (Product $p) => [
                'name' => $p->name,
                'url' => route('shop.show', $p),
                'price' => number_format((float) $p->price, 2),
                'description' => $p->short_description,
            ]);

        return response()->json(['data' => $results]);
    }
}
