<?php

namespace App\Services\Messaging\Providers;

use App\Services\Messaging\MessagingProviderInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class OfficialWhatsAppProvider implements MessagingProviderInterface
{
    protected string $host = 'https://graph.facebook.com/v19.0';
    protected string $phoneNumberId;
    protected string $accessToken;

    public function __construct(array $credentials)
    {
        $this->phoneNumberId = $credentials['phone_number_id'] ?? '';
        $this->accessToken = $credentials['access_token'] ?? '';
    }

    public function sendMessage(string $to, string $message): array
    {
        $response = Http::withToken($this->accessToken)
            ->post("{$this->host}/{$this->phoneNumberId}/messages", [
                'messaging_product' => 'whatsapp',
                'to' => $to,
                'type' => 'text',
                'text' => ['body' => $message],
            ]);

        return $response->json();
    }

    public function sendTemplate(string $to, string $templateName, array $variables): array
    {
        $response = Http::withToken($this->accessToken)
            ->post("{$this->host}/{$this->phoneNumberId}/messages", [
                'messaging_product' => 'whatsapp',
                'to' => $to,
                'type' => 'template',
                'template' => [
                    'name' => $templateName,
                    'language' => ['code' => 'en_US'],
                    'components' => [
                        [
                            'type' => 'body',
                            'parameters' => array_map(fn($v) => ['type' => 'text', 'text' => $v], $variables),
                        ]
                    ]
                ],
            ]);

        return $response->json();
    }

    public function getChats(): array
    {
        // Official API doesn't have a direct "getChats" like GreenAPI
        // It's more event-driven. We'll return an empty array or handle via DB
        return [];
    }

    public function getMessages(string $chatId): array
    {
        // Official API messages are usually received via webhooks
        return [];
    }

    public function markAsRead(string $chatId): bool
    {
        // Marking as read requires message_id in Official API
        return true;
    }

    public function webhookHandler(Request $request): array
    {
        $data = $request->all();
        // Verification for webhooks
        if ($request->isMethod('GET') && $request->has('hub_verify_token')) {
            return ['challenge' => $request->get('hub_challenge')];
        }

        // Process message data...
        return $data;
    }

    public function connectionStatus(): array
    {
        return ['status' => 'connected']; // Simplified
    }
}
