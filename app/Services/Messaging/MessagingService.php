<?php

namespace App\Services\Messaging;

use App\Models\WhatsappAccount;
use App\Services\Messaging\Providers\GreenApiProvider;
use App\Services\Messaging\Providers\OfficialWhatsAppProvider;
use Exception;

class MessagingService
{
    /**
     * Resolve the provider instance based on the account settings.
     */
    public function resolve(WhatsappAccount $account): MessagingProviderInterface
    {
        return match ($account->provider) {
            'green_api' => new GreenApiProvider($account->credentials),
            'official' => new OfficialWhatsAppProvider($account->credentials),
            default => throw new Exception("Unsupported messaging provider: {$account->provider}"),
        };
    }
}
