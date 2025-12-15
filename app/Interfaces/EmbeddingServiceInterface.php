<?php

namespace App\Interfaces;

interface EmbeddingServiceInterface
{
    public function getEmbedding(string $text): array;
}