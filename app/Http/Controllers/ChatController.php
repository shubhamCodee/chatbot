<?php

namespace App\Http\Controllers;

use App\Services\ChatbotOrchestrator;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChatController extends Controller
{
    protected ChatbotOrchestrator $orchestrator;

    public function __construct(ChatbotOrchestrator $orchestrator)
    {
        $this->orchestrator = $orchestrator;
    }

    public function index(): View
    {
        return view('chat');
    }

    public function ask(Request $request): View
    {
        $request->validate([
            'question' => 'required|string|min:2',
        ]);

        try {
            $answer = $this->orchestrator->ask($request->input('question'));

            return view('chat', [
                'answer' => $answer,
                'question' => $request->input('question')
            ]);

        } catch (\Exception $e) {
            return view('chat', [
                'error' => "Error: " . $e->getMessage()
            ]);
        }
    }
}