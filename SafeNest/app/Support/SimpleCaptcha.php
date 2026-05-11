<?php

namespace App\Support;

class SimpleCaptcha
{
    /**
     * Generate a small arithmetic challenge and store expected answer in session.
     *
     * @return array{question: string, session_key: string}
     */
    public static function generate(string $sessionKey): array
    {
        $a = random_int(1, 9);
        $b = random_int(1, 9);
        session()->put($sessionKey, (string) ($a + $b));

        return [
            'question' => "{$a} + {$b} = ?",
            'session_key' => $sessionKey,
        ];
    }
}

