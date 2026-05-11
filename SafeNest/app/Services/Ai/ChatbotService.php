<?php

namespace App\Services\Ai;

use App\Models\AiChatMessage;
use App\Models\User;

class ChatbotService
{
    public function __construct(private readonly PythonAiBridge $bridge)
    {
    }

    /**
     * @param  array<string,mixed>  $context
     * @return array<string,mixed>
     */
    public function ask(User $user, string $question, array $context = []): array
    {
        AiChatMessage::query()->create([
            'user_id' => $user->id,
            'role' => 'user',
            'message' => $question,
            'meta' => ['context' => $context],
        ]);

        $payload = [
            'question' => $question,
            'context' => $context,
        ];

        $py = $this->bridge->run('chat', $payload);
        $answer = (string) ($py['answer'] ?? $this->fallback($question));
        $meta = [
            'intent' => $py['intent'] ?? 'fallback',
            'confidence' => $py['confidence'] ?? 0.65,
            'source' => $py ? 'python' : 'laravel-fallback',
        ];

        $assistant = AiChatMessage::query()->create([
            'user_id' => $user->id,
            'role' => 'assistant',
            'message' => $answer,
            'meta' => $meta,
        ]);

        return [
            'answer' => $assistant->message,
            'meta' => $assistant->meta,
        ];
    }

    private function fallback(string $question): string
    {
        $q = strtolower($question);
        if (str_contains($q, 'install')) {
            return 'Installation tip: start with doorbell and lock pairing, then configure camera zones and motion sensitivity.';
        }
        if (str_contains($q, 'recommend')) {
            return 'Recommendation tip: combine smart lock + video doorbell + alarm hub, then expand with outdoor cameras.';
        }

        return 'I can help with product guidance, FAQs, and setup steps. Share your home size and priorities for better recommendations.';
    }
}

