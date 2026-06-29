<?php

namespace App\Services\Ai;

class AiChatClient
{
    public function __construct(
        private OpenAiClient $openAi,
        private LocalAiClient $local,
    ) {}

    public static function isAvailable(): bool
    {
        if (! config('imobplus.ai.enabled')) {
            return false;
        }

        if (filled(config('imobplus.ai.openai_api_key'))) {
            return true;
        }

        if (! config('imobplus.ai.mock_in_local')) {
            return false;
        }

        return ! app()->environment('production');
    }

    public static function isMockMode(): bool
    {
        return self::isAvailable() && ! filled(config('imobplus.ai.openai_api_key'));
    }

    /**
     * @param  list<array{role: string, content: string}>  $messages
     */
    public function chat(array $messages, float $temperature = 0.7, int $maxTokens = 1500): string
    {
        if (filled(config('imobplus.ai.openai_api_key'))) {
            return $this->openAi->chat($messages, $temperature, $maxTokens);
        }

        return $this->local->chat($messages);
    }
}
