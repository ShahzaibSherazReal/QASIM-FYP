<?php

namespace App\Http\Controllers\Ai;

use App\Http\Controllers\Controller;
use App\Http\Requests\Ai\ChatbotRequest;
use App\Models\AiChatMessage;
use App\Services\Ai\ChatbotService;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class ChatbotController extends Controller
{
    public function __construct(private readonly ChatbotService $service)
    {
    }

    public function index(): View
    {
        $messages = AiChatMessage::query()
            ->where('user_id', auth()->id())
            ->latest()
            ->take(30)
            ->get()
            ->reverse()
            ->values();

        return view('ai.chatbot', compact('messages'));
    }

    public function ask(ChatbotRequest $request): JsonResponse
    {
        $response = $this->service->ask(
            $request->user(),
            $request->string('question')->toString(),
            ['home_size' => $request->input('home_size')]
        );

        return response()->json([
            'status' => 'ok',
            'answer' => $response['answer'],
            'meta' => $response['meta'],
        ]);
    }
}

