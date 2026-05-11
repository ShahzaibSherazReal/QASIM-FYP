<?php

namespace App\Http\Controllers\Ai;

use App\Http\Controllers\Controller;
use App\Http\Requests\Ai\GenerateRecommendationRequest;
use App\Models\AiProductBundle;
use App\Models\Category;
use App\Models\Recommendation;
use App\Services\Ai\RecommendationService;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class RecommendationController extends Controller
{
    public function __construct(private readonly RecommendationService $service)
    {
    }

    public function index(): View
    {
        $user = auth()->user();
        $categories = Category::query()->where('is_active', true)->orderBy('sort_order')->get();
        $recommendations = Recommendation::query()->where('user_id', $user->id)->with('product.category')->orderByDesc('relevance_score')->take(8)->get();
        $bundles = AiProductBundle::query()->where('user_id', $user->id)->orderByDesc('confidence_score')->take(4)->get();

        return view('ai.recommendations', compact('categories', 'recommendations', 'bundles'));
    }

    public function generate(GenerateRecommendationRequest $request): JsonResponse
    {
        $preferences = [
            'home_size' => (float) $request->input('home_size'),
            'location' => (string) $request->input('location', ''),
            'category_interests' => $request->input('category_interests', []),
        ];

        $result = $this->service->generateForUser($request->user(), $preferences);

        return response()->json([
            'status' => 'ok',
            'recommendations' => $result['recommendations'],
            'bundles' => $result['bundles'],
        ]);
    }
}

