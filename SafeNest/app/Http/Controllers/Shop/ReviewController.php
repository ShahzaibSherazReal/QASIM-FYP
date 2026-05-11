<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Http\Requests\Shop\StoreReviewRequest;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;

class ReviewController extends Controller
{
    public function store(StoreReviewRequest $request, Product $product): RedirectResponse
    {
        abort_unless($product->is_active, 404);

        Review::updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'product_id' => $product->id,
            ],
            [
                'rating' => $request->integer('rating'),
                'title' => $request->input('title'),
                'body' => $request->input('body'),
                'is_approved' => false,
            ]
        );

        return back()->with('status', __('Thanks — your review will appear after moderation.'));
    }
}
