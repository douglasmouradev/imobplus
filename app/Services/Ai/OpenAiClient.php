<?php

namespace App\Services\Ai;

use App\Exceptions\AiServiceException;
use Illuminate\Support\Facades\Http;

class OpenAiClient
{
    /**
     * @param  list<array{role: string, content: string}>  $messages
     */
    public function chat(array $messages, float $temperature = 0.7, int $maxTokens = 1500): string
    {
        $apiKey = config('imobplus.ai.openai_api_key');

        if (! filled($apiKey)) {
            throw new AiServiceException('Chave da API OpenAI não configurada.');
        }

        $response = Http::withToken($apiKey)
            ->timeout((int) config('imobplus.ai.timeout', 60))
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('imobplus.ai.model', 'gpt-4o-mini'),
                'messages' => $messages,
                'temperature' => $temperature,
                'max_tokens' => $maxTokens,
            ]);

        if (! $response->successful()) {
            $message = $response->json('error.message') ?? 'Erro desconhecido na API de IA';

            throw new AiServiceException('Falha na API de IA: '.$message);
        }

        $content = trim((string) $response->json('choices.0.message.content', ''));

        if ($content === '') {
            throw new AiServiceException('A IA retornou uma resposta vazia.');
        }

        return $content;
    }
}
