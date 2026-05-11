<?php

namespace App\Services\Ai;

use App\Models\AiProductBundle;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Recommendation;
use App\Models\User;
use App\Models\UserBrowsingHistory;
use Illuminate\Support\Collection;

class RecommendationService
{
    public function __construct(private readonly PythonAiBridge $bridge)
    {
    }

    /**
     * @param  array<string, mixed>  $preferences
     * @return array{recommendations: array<int, array<string,mixed>>, bundles: array<int, array<string,mixed>>}
     */
    public function generateForUser(User $user, array $preferences): array
    {
        $products = Product::query()
            ->where('is_active', true)
            ->with(['category', 'reviews' => fn ($q) => $q->where('is_approved', true)])
            ->get();

        $browsing = UserBrowsingHistory::query()
            ->where('user_id', $user->id)
            ->latest('viewed_at')
            ->take(40)
            ->get(['product_id', 'view_count', 'viewed_at'])
            ->toArray();

        $purchases = OrderItem::query()
            ->whereHas('order', fn ($q) => $q->where('user_id', $user->id))
            ->with('product.category')
            ->latest()
            ->take(50)
            ->get()
            ->map(fn (OrderItem $item) => [
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'category_slug' => $item->product?->category?->slug,
            ])
            ->toArray();

        $pyPayload = [
            'user' => ['id' => $user->id],
            'preferences' => $preferences,
            'browsing' => $browsing,
            'purchases' => $purchases,
            'products' => $products->map(fn (Product $p) => [
                'id' => $p->id,
                'category_slug' => $p->category?->slug,
                'rating_avg' => round((float) $p->reviews->avg('rating'), 2),
            ])->toArray(),
        ];

        $result = $this->bridge->run('recommend', $pyPayload) ?? $this->fallbackRecommend($products, $preferences);
        $recommendations = is_array($result['recommendations'] ?? null) ? $result['recommendations'] : [];
        $bundles = is_array($result['bundles'] ?? null) ? $result['bundles'] : [];

        Recommendation::query()->where('user_id', $user->id)->delete();
        AiProductBundle::query()->where('user_id', $user->id)->delete();

        foreach ($recommendations as $rec) {
            $productId = (int) ($rec['product_id'] ?? 0);
            if ($productId <= 0) {
                continue;
            }

            Recommendation::query()->create([
                'user_id' => $user->id,
                'product_id' => $productId,
                'relevance_score' => (float) ($rec['score'] ?? 0),
                'reason' => (string) ($rec['reason'] ?? 'AI recommendation'),
                'context' => [
                    'source' => 'ai_recommendation',
                    'preferences' => $preferences,
                ],
            ]);
        }

        foreach ($bundles as $bundle) {
            AiProductBundle::query()->create([
                'user_id' => $user->id,
                'name' => (string) ($bundle['name'] ?? 'AI Bundle'),
                'confidence_score' => (float) ($bundle['confidence_score'] ?? 0),
                'reason' => (string) ($bundle['reason'] ?? ''),
                'product_ids' => array_values(array_map('intval', $bundle['product_ids'] ?? [])),
                'meta' => ['source' => 'ai_recommendation'],
            ]);
        }

        $storedBundles = AiProductBundle::query()
            ->where('user_id', $user->id)
            ->orderByDesc('confidence_score')
            ->take(4)
            ->get();

        $bundleProductIds = $storedBundles
            ->flatMap(fn (AiProductBundle $bundle) => $bundle->product_ids ?? [])
            ->map(fn ($id) => (int) $id)
            ->filter()
            ->unique()
            ->values()
            ->all();

        $bundleProductsMap = Product::query()
            ->with('category')
            ->whereIn('id', $bundleProductIds)
            ->get()
            ->keyBy('id');

        return [
            'recommendations' => Recommendation::query()
                ->where('user_id', $user->id)
                ->with('product.category')
                ->orderByDesc('relevance_score')
                ->take(8)
                ->get()
                ->map(fn (Recommendation $r) => [
                    'product' => $r->product,
                    'score' => $r->relevance_score,
                    'reason' => $r->reason,
                ])
                ->toArray(),
            'bundles' => $storedBundles
                ->map(function (AiProductBundle $b) use ($bundleProductsMap) {
                    $products = collect($b->product_ids ?? [])
                        ->map(fn ($id) => $bundleProductsMap->get((int) $id))
                        ->filter()
                        ->values();
                    return [
                        'name' => $b->name,
                        'confidence_score' => $b->confidence_score,
                        'reason' => $b->reason,
                        'products' => $products,
                    ];
                })
                ->toArray(),
        ];
    }

    /**
     * @param  Collection<int, Product>  $products
     * @param  array<string,mixed>  $preferences
     * @return array<string, mixed>
     */
    private function fallbackRecommend(Collection $products, array $preferences): array
    {
        $homeSize = (float) ($preferences['home_size'] ?? 1400);
        $interestSet = collect($preferences['category_interests'] ?? [])->map(fn ($x) => (string) $x)->values();

        $recs = $products->map(function (Product $p) use ($homeSize, $interestSet) {
            $score = 20.0;
            if ($interestSet->contains($p->category?->slug)) {
                $score += 30;
            }
            if ($p->is_featured) {
                $score += 12;
            }
            if ($homeSize >= 2200 && in_array($p->category?->slug, ['cctv-cameras', 'ai-surveillance-kits', 'motion-sensors'], true)) {
                $score += 18;
            }

            return [
                'product_id' => $p->id,
                'score' => min(100, round($score, 2)),
                'reason' => 'Fallback recommendation based on profile interests',
            ];
        })->sortByDesc('score')->take(8)->values()->all();

        return [
            'recommendations' => $recs,
            'bundles' => [],
        ];
    }
}

