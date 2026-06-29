<?php

namespace App\Services\Messaging;

use Illuminate\Http\Request;

interface MessagingProviderInterface
{
    /**
     * Send a text message.
     */
    public function sendMessage(string $to, string $message): array;

    /**
     * Send a template message.
     */
    public function sendTemplate(string $to, string $templateName, array $variables): array;

    /**
     * Get list of chats/conversations.
     */
    public function getChats(): array;

    /**
     * Get messages for a specific chat.
     */
    public function getMessages(string $chatId): array;

    /**
     * Mark a chat as read.
     */
    public function markAsRead(string $chatId): bool;

    /**
     * Handle incoming webhooks.
     */
    public function webhookHandler(Request $request): array;

    /**
     * Get the connection status of the instance.
     */
    public function connectionStatus(): array;
}
