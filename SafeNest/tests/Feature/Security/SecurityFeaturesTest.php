<?php

namespace Tests\Feature\Security;

use App\Models\FraudLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_security_headers_are_applied_on_web_responses(): void
    {
        $response = $this->get(route('home'));

        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Content-Security-Policy');
    }

    public function test_suspicious_input_is_blocked_and_logged(): void
    {
        $response = $this->postJson('/login', [
            'email' => "attacker@example.com<script>alert('xss')</script>",
            'password' => 'password',
            'captcha_answer' => '1',
        ]);

        $response->assertStatus(422)
            ->assertJsonPath('message', 'Suspicious request blocked.');

        $this->assertDatabaseHas('fraud_logs', [
            'event_type' => 'suspicious_input_detected',
            'severity' => 'high',
        ]);
    }
}
