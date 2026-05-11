<?php

namespace App\Services\Ai;

use App\Models\Product;
use App\Models\RiskAnalysis;
use App\Models\User;

class RiskAnalyzerService
{
    public function __construct(private readonly PythonAiBridge $bridge)
    {
    }

    /**
     * @param  array<string,mixed>  $input
     * @return array<string,mixed>
     */
    public function analyze(User $user, array $input): array
    {
        $pyResult = $this->bridge->run('risk', $input);
        $result = $pyResult ?? $this->fallback($input);

        $categories = array_values(array_map('strval', $result['recommended_categories'] ?? []));
        $products = Product::query()
            ->where('is_active', true)
            ->whereHas('category', fn ($q) => $q->whereIn('slug', $categories))
            ->take(8)
            ->get();

        $analysis = RiskAnalysis::query()->create([
            'user_id' => $user->id,
            'order_id' => null,
            'risk_score' => 100 - (float) ($result['safety_score'] ?? 0),
            'summary' => (string) ($result['summary'] ?? 'Home risk analyzed.'),
            'metadata' => [
                'input' => $input,
                'safety_score' => (float) ($result['safety_score'] ?? 0),
                'risk_level' => (string) ($result['risk_level'] ?? 'Medium Risk'),
                'recommended_categories' => $categories,
                'model' => $pyResult ? 'python-heuristic-v1' : 'laravel-fallback-v1',
            ],
        ]);

        return [
            'analysis_id' => $analysis->id,
            'safety_score' => (float) ($result['safety_score'] ?? 0),
            'risk_level' => (string) ($result['risk_level'] ?? 'Medium Risk'),
            'summary' => (string) ($result['summary'] ?? ''),
            'recommended_categories' => $categories,
            'products' => $products,
        ];
    }

    /**
     * @param  array<string,mixed>  $input
     * @return array<string,mixed>
     */
    private function fallback(array $input): array
    {
        $homeSize = (float) ($input['home_size'] ?? 1200);
        $floors = (int) ($input['floors'] ?? 1);
        $entryPoints = (int) ($input['entry_points'] ?? 2);
        $neighborhood = strtolower((string) ($input['neighborhood_type'] ?? 'medium'));
        $visibility = strtolower((string) ($input['outdoor_visibility'] ?? 'medium'));

        $risk = 0.0;
        $risk += min(20, max(0, ($homeSize - 900) / 300));
        $risk += min(20, $floors * 4);
        $risk += min(28, $entryPoints * 3.5);
        $risk += match ($neighborhood) {
            'high' => 18,
            'low' => 6,
            default => 12,
        };
        $risk += match ($visibility) {
            'low' => 14,
            'high' => 5,
            default => 10,
        };

        $risk = max(0, min(100, $risk));
        $safety = round(100 - $risk, 2);
        $level = $safety >= 75 ? 'Low Risk' : ($safety >= 45 ? 'Medium Risk' : 'High Risk');

        $categories = [];
        if ($entryPoints >= 4) {
            $categories[] = 'smart-locks';
            $categories[] = 'smart-doorbells';
        }
        if ($floors >= 2 || $homeSize >= 2000) {
            $categories[] = 'cctv-cameras';
            $categories[] = 'motion-sensors';
        }
        if ($level !== 'Low Risk') {
            $categories[] = 'smart-alarms';
            $categories[] = 'ai-surveillance-kits';
        }

        return [
            'safety_score' => $safety,
            'risk_level' => $level,
            'summary' => 'Fallback risk model executed using weighted home-risk factors.',
            'recommended_categories' => array_values(array_unique($categories)),
        ];
    }
}

