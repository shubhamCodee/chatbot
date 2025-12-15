<?php

namespace App\Interfaces;

interface KnowledgeBaseRepositoryInterface
{
    public function search(array $vector, int $limit = 3): string;
}