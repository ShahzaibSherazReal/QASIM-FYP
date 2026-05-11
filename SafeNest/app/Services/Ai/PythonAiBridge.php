<?php

namespace App\Services\Ai;

use Illuminate\Support\Facades\File;
use Symfony\Component\Process\Process;

class PythonAiBridge
{
    /**
     * @return array<string, mixed>|null
     */
    public function run(string $task, array $payload): ?array
    {
        $runnerPath = base_path('python_ai/runner.py');
        if (! File::exists($runnerPath)) {
            return null;
        }

        $commands = [
            ['python', $runnerPath, $task],
            ['py', $runnerPath, $task],
            ['python3', $runnerPath, $task],
        ];

        foreach ($commands as $cmd) {
            try {
                $process = new Process($cmd, base_path(), null, json_encode($payload, JSON_THROW_ON_ERROR), 10);
                $process->run();

                if (! $process->isSuccessful()) {
                    continue;
                }

                $decoded = json_decode($process->getOutput(), true);
                if (is_array($decoded)) {
                    return $decoded;
                }
            } catch (\Throwable) {
                continue;
            }
        }

        return null;
    }
}

