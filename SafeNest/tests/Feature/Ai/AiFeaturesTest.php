<?php

namespace Tests\Feature\Ai;

use App\Models\User;
use App\Services\Ai\ChatbotService;
use App\Services\Ai\RecommendationService;
use App\Services\Ai\RiskAnalyzerService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class AiFeaturesTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_recommendation_generation_endpoint_returns_ok_payload(): void
    {
        $user = User::factory()->create();
        $service = Mockery::mock(RecommendationService::class);
        $service->shouldReceive('generateForUser')->once()->andReturn([
            'recommendations' => [],
            'bundles' => [],
        ]);
        $this->app->instance(RecommendationService::class, $service);

        $this->actingAs($user)
            ->postJson(route('ai.recommendations.generate'), [
                'home_size' => 1200,
                'location' => 'Lahore',
                'category_interests' => ['cctv-cameras'],
            ])
            ->assertOk()
            ->assertJson(['status' => 'ok']);
    }

    public function test_risk_analyzer_endpoint_returns_structured_result(): void
    {
        $user = User::factory()->create();
        $service = Mockery::mock(RiskAnalyzerService::class);
        $service->shouldReceive('analyze')->once()->andReturn([
            'analysis_id' => 'RA-1',
            'safety_score' => 81.5,
            'risk_level' => 'low',
            'summary' => 'Low risk profile.',
            'recommended_categories' => ['cctv-cameras'],
            'products' => [],
        ]);
        $this->app->instance(RiskAnalyzerService::class, $service);

        $this->actingAs($user)
            ->postJson(route('ai.risk.analyze'), [
                'home_size' => 1100,
                'floors' => 2,
                'entry_points' => 3,
                'neighborhood_type' => 'medium',
                'outdoor_visibility' => 'high',
            ])
            ->assertOk()
            ->assertJsonPath('result.risk_level', 'low');
    }

    public function test_chatbot_endpoint_returns_answer(): void
    {
        $user = User::factory()->create();
        $service = Mockery::mock(ChatbotService::class);
        $service->shouldReceive('ask')->once()->andReturn([
            'answer' => 'Install cameras at entry points.',
            'meta' => ['model' => 'test'],
        ]);
        $this->app->instance(ChatbotService::class, $service);

        $this->actingAs($user)
            ->postJson(route('ai.chatbot.ask'), [
                'question' => 'How can I improve home security?',
                'home_size' => 1500,
            ])
            ->assertOk()
            ->assertJsonPath('answer', 'Install cameras at entry points.');
    }
}
