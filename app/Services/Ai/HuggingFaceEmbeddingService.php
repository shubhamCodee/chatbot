<?php

namespace App\Services\Ai;

use App\Interfaces\EmbeddingServiceInterface;
use Illuminate\Support\Facades\Http;
use Exception;

class HuggingFaceEmbeddingService implements EmbeddingServiceInterface
{
    protected string $apiUrl;
    protected string $apiToken;

    public function __construct()
    {
        $modelId = config('services.huggingface.model_id');
        
        $this->apiUrl = "https://router.huggingface.co/hf-inference/models/{$modelId}/pipeline/feature-extraction";
        
        $this->apiToken = config('services.huggingface.token');
    }

    public function getEmbedding(string $text): array
    {
        $response = Http::withToken($this->apiToken)
            ->retry(3, 100)
            ->post($this->apiUrl, [
                'inputs' => $text,
                'options' => ['wait_for_model' => true]
            ]);

        if ($response->failed()) {
            throw new Exception("HuggingFace API Error: " . $response->body());
        }

        return $response->json();
    }
}