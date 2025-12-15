<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Interfaces\EmbeddingServiceInterface;
use App\Services\Ai\HuggingFaceEmbeddingService;
use App\Interfaces\KnowledgeBaseRepositoryInterface;
use App\Repositories\PineconeRepository;
use App\Interfaces\LlmServiceInterface;
use App\Services\Ai\GeminiService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(EmbeddingServiceInterface::class, HuggingFaceEmbeddingService::class);

        $this->app->bind(KnowledgeBaseRepositoryInterface::class, PineconeRepository::class);

        $this->app->bind(LlmServiceInterface::class, GeminiService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}