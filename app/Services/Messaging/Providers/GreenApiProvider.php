<?php

namespace App\Services\Messaging\Providers;

use App\Services\Messaging\MessagingProviderInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class GreenApiProvider implements MessagingProviderInterface
{
    protected string $host = 'https://api.green-api.com';
    protected string $instanceId;
    protected string $apiTokenInstance;

    public function __construct(array $credentials)
    {
        $this->instanceId = $credentials['instance_id'] ?? '';
        $this->apiTokenInstance = $credentials['api_token_instance'] ?? '';
    }

    public function sendMessage(string $to, string $message): array
    {
        $response = Http::post("{$this->host}/waInstance{$this->instanceId}/sendMessage/{$this->apiTokenInstance}", [
            'chatId' => "{$to}@c.us",
            'message' => $message,
        ]);

        return $response->json();
    }

    public function sendTemplate(string $to, string $templateName, array $variables): array
    {
        // GreenAPI uses specific template sending logic, often just sending text with variables replaced
        // This is a placeholder for actual template logic
        return [];
    }

    public function getChats(): array
    {
        $response = Http::get("{$this->host}/waInstance{$this->instanceId}/getChats/{$this->apiTokenInstance}");
        return $response->json() ?? [];
    }

    public function getMessages(string $chatId): array
    {
        $response = Http::post("{$this->host}/waInstance{$this->instanceId}/getChatHistory/{$this->apiTokenInstance}", [
            'chatId' => $chatId,
            'count' => 50,
        ]);
        return $response->json() ?? [];
    }

    public function markAsRead(string $chatId): bool
    {
        $response = Http::post("{$this->host}/waInstance{$this->instanceId}/readChat/{$this->apiTokenInstance}", [
            'chatId' => $chatId,
        ]);
        return $response->successful();
    }

    public function webhookHandler(Request $request): array
    {
        $data = $request->all();
        // Map GreenAPI webhook data to our internal format
        return [
            'type' => $data['typeWebhook'] ?? 'unknown',
            'sender' => $data['senderData']['chatId'] ?? null,
            'text' => $data['messageData']['textMessageData']['textMessage'] ?? null,
            'timestamp' => $data['timestamp'] ?? now()->timestamp,
        ];
    }

    public function connectionStatus(): array
    {
        $response = Http::get("{$this->host}/waInstance{$this->instanceId}/getStateInstance/{$this->apiTokenInstance}");
        return $response->json() ?? ['stateInstance' => 'unknown'];
    }
}
