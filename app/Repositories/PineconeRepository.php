<?php

namespace App\Repositories;

use App\Interfaces\KnowledgeBaseRepositoryInterface;
use Probots\Pinecone\Client as PineconeClient;
use Exception;

class PineconeRepository implements KnowledgeBaseRepositoryInterface
{
    protected PineconeClient $client;

    public function __construct()
    {
        $apiKey = env('PINECONE_API_KEY');
        $indexHost = env('PINECONE_INDEX_HOST'); 

        if (!$apiKey || !$indexHost) {
            throw new Exception("Pinecone Configuration Missing. Check your .env file.");
        }

        $this->client = new PineconeClient($apiKey);
        
        $this->client->setIndexHost($indexHost);
    }

    public function search(array $vector, int $limit = 3): string
    {
        $response = $this->client->data()->vectors()->query(
            vector: $vector,
            topK: $limit,
            includeMetadata: true
        );

        $matches = $response->json('matches');

        if (empty($matches)) {
            return "";
        }

        $context = "";
        foreach ($matches as $match) {
            if (isset($match['metadata']['text'])) {
                $context .= $match['metadata']['text'] . "\n---\n";
            }
        }

        return $context;
    }
}