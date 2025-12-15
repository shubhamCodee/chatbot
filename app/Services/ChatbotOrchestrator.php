<?php

namespace App\Services;

use App\Interfaces\EmbeddingServiceInterface;
use App\Interfaces\KnowledgeBaseRepositoryInterface;
use App\Interfaces\LlmServiceInterface;

class ChatbotOrchestrator
{
    protected EmbeddingServiceInterface $embeddingService;
    protected KnowledgeBaseRepositoryInterface $repository;
    protected LlmServiceInterface $llmService;

    public function __construct(
        EmbeddingServiceInterface $embeddingService,
        KnowledgeBaseRepositoryInterface $repository,
        LlmServiceInterface $llmService
    ) {
        $this->embeddingService = $embeddingService;
        $this->repository = $repository;
        $this->llmService = $llmService;
    }

    public function ask(string $question): string
    {
        $vector = $this->embeddingService->getEmbedding($question);

        $context = $this->repository->search($vector);

        $systemPrompt = "You are a helpful assistant for Enjay IT Solutions. Use the following context to answer the user's question. If the answer is not in the context, say you don't know.\n\n";
        $fullPrompt = $systemPrompt . "Context:\n" . $context . "\n\nQuestion:\n" . $question;

        $answer = $this->llmService->generateResponse($fullPrompt);

        return $answer;
    }
}