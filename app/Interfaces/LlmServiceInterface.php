<?php

namespace App\Interfaces;

interface LlmServiceInterface
{
    public function generateResponse(string $prompt): string;
}