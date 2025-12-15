<?php

namespace App\Services\Ai;

use App\Interfaces\LlmServiceInterface;
use Gemini\Laravel\Facades\Gemini;

class GeminiService implements LlmServiceInterface
{
    protected string $model;

    public function __construct()
    {
        $this->model = env('GEMINI_MODEL', 'gemini-1.5-flash');
    }

    public function generateResponse(string $prompt): string
    {
        $result = Gemini::generativeModel(model: $this->model)->generateContent($prompt);

        return $result->text();
    }
}