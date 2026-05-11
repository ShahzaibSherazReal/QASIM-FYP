<?php

namespace App\Http\Controllers\Consultant;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Recommendation;
use App\Models\RiskAnalysis;
use Illuminate\View\View;

class ConsultantDashboardController extends Controller
{
    public function __invoke(): View
    {
        $riskProfiles = RiskAnalysis::query()->with(['user', 'order'])->latest()->take(10)->get();
        $kits = Product::query()
            ->where('is_active', true)
            ->where(function ($q) {
                $q->where('name', 'like', '%kit%')
                    ->orWhere('name', 'like', '%AI%')
                    ->orWhere('name', 'like', '%surveillance%');
            })
            ->take(8)
            ->get();

        $topRecommendations = Recommendation::query()->with(['user', 'product'])->orderByDesc('relevance_score')->take(8)->get();

        return view('consultant.dashboard', compact('riskProfiles', 'kits', 'topRecommendations'));
    }
}
