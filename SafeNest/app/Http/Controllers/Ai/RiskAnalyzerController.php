<?php

namespace App\Http\Controllers\Ai;

use App\Http\Controllers\Controller;
use App\Http\Requests\Ai\RiskAnalyzerRequest;
use App\Services\Ai\RiskAnalyzerService;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class RiskAnalyzerController extends Controller
{
    public function __construct(private readonly RiskAnalyzerService $service)
    {
    }

    public function index(): View
    {
        return view('ai.risk-analyzer');
    }

    public function analyze(RiskAnalyzerRequest $request): JsonResponse
    {
        $input = $request->validated();
        $result = $this->service->analyze($request->user(), $input);

        return response()->json([
            'status' => 'ok',
            'result' => [
                'analysis_id' => $result['analysis_id'],
                'safety_score' => $result['safety_score'],
                'risk_level' => $result['risk_level'],
                'summary' => $result['summary'],
                'recommended_categories' => $result['recommended_categories'],
                'products' => $result['products'],
            ],
        ]);
    }
}

