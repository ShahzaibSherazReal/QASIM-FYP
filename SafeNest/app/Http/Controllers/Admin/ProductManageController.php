<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductManageController extends Controller
{
    public function index(): View
    {
        $products = Product::query()->with('category')->latest()->paginate(15);

        return view('admin.products.index', compact('products'));
    }

    public function create(): View
    {
        $categories = Category::query()->where('is_active', true)->orderBy('name')->get();

        return view('admin.products.create', compact('categories'));
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        Product::create([
            ...$request->safe()->except(['is_featured', 'is_active']),
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.products.index')->with('status', __('Product created.'));
    }

    public function edit(Product $product): View
    {
        $categories = Category::query()->where('is_active', true)->orderBy('name')->get();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $product->update([
            ...$request->safe()->except(['is_featured', 'is_active']),
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.products.index')->with('status', __('Product updated.'));
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('admin.products.index')->with('status', __('Product removed.'));
    }

    public function destroyAll(): RedirectResponse
    {
        $deletableQuery = Product::query()->whereDoesntHave('orderItems');
        $deletableCount = (clone $deletableQuery)->count();
        $protectedCount = Product::query()->whereHas('orderItems')->count();

        $deletableQuery->delete();

        $message = __('All removable products deleted (:count).', ['count' => $deletableCount]);
        if ($protectedCount > 0) {
            $message .= ' '.__(':count products were kept because they are linked to existing orders.', ['count' => $protectedCount]);
        }

        return redirect()->route('admin.products.index')->with('status', $message);
    }

    public function uploadImages(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            // Secure upload validation: restrict MIME types, extension, size, and dimensions.
            'image_file' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072', 'dimensions:min_width=300,min_height=300,max_width=5000,max_height=5000'],
            'image_url' => ['nullable', 'url', 'max:2048'],
        ]);

        if (empty($data['image_file']) && empty($data['image_url'])) {
            return back()->withErrors(['image_file' => __('Provide either an image file or URL.')]);
        }

        $nextSort = (int) (ProductImage::query()->where('product_id', $product->id)->max('sort_order') ?? 0) + 1;
        $url = null;

        if (! empty($data['image_file'])) {
            $path = $request->file('image_file')->store('products', 'public');
            $url = Storage::disk('public')->url($path);
        } elseif (! empty($data['image_url'])) {
            $url = $data['image_url'];
        }

        ProductImage::create([
            'product_id' => $product->id,
            'url' => (string) $url,
            'sort_order' => $nextSort,
        ]);

        return back()->with('status', __('Image added.'));
    }
}
