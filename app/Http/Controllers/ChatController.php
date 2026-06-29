<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\Contact;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        $query = Conversation::with(['contact', 'whatsappAccount']);

        if (auth()->user()->role->slug === 'sales-agent') {
            $query->whereHas('contact', function($q) {
                $q->where('user_id', auth()->id());
            });
        }

        $conversations = $query->orderBy('last_message_at', 'desc')
            ->get()
            ->map(function ($conversation) {
                return [
                    'id' => $conversation->id,
                    'name' => $conversation->contact->name,
                    'phone' => $conversation->contact->phone,
                    'lastMessage' => $conversation->messages()->latest()->first()?->content ?? 'No messages yet',
                    'time' => $conversation->last_message_at?->diffForHumans() ?? 'Never',
                    'unread' => $conversation->messages()->where('direction', 'inbound')->whereNull('read_at')->count(),
                    'online' => false,
                ];
            });

        $activeConversation = null;
        if ($request->filled('id')) {
            $activeConversation = Conversation::with(['contact', 'messages'])->find($request->id);
        } elseif ($request->filled('contact')) {
            $activeConversation = Conversation::with(['contact', 'messages'])
                ->where('contact_id', $request->contact)
                ->first();
            
            if (!$activeConversation) {
                $contact = \App\Models\Contact::find($request->contact);
                if ($contact) {
                    $activeConversation = (object)[
                        'id' => null,
                        'contact_id' => $contact->id,
                        'contact' => $contact,
                        'messages' => [],
                        'is_placeholder' => true
                    ];
                }
            }
        }

        if ($activeConversation && isset($activeConversation->id)) {
            // Mark messages as read
            $activeConversation->messages()
                ->where('direction', 'inbound')
                ->whereNull('read_at')
                ->update(['read_at' => now()]);
        }

        $contactsQuery = Contact::query();
        if (auth()->user()->role->slug === 'sales-agent') {
            $contactsQuery->where('user_id', auth()->id());
        }

        $allContacts = $contactsQuery->orderBy('name')->get()->map(function ($contact) {
            return [
                'id' => $contact->id,
                'name' => $contact->name,
                'phone' => $contact->phone,
                'status' => $contact->status,
                'lastMessage' => $contact->phone,
                'time' => '',
                'unread' => 0,
                'online' => false,
                'isContact' => true
            ];
        });

        return Inertia::render('Chat/Index', [
            'initialConversations' => $conversations,
            'allContacts' => $allContacts,
            'activeConv' => $activeConversation,
            'templates' => \App\Models\Template::with('category')->get(),
        ]);
    }

    public function sendMessage(Request $request, $conversationId)
    {
        $validated = $request->validate([
            'content' => 'required|string',
            'contact_id' => 'nullable|exists:contacts,id',
        ]);

        if ($conversationId === 'new') {
            $whatsappAccount = \App\Models\WhatsappAccount::first();
            
            // For now, if no account exists, we'll use a dummy or throw error
            // But let's try to create one if possible or find one
            
            $conversation = Conversation::create([
                'contact_id' => $validated['contact_id'],
                'whatsapp_account_id' => $whatsappAccount?->id ?? 1, // Fallback to 1 if none exists for now
                'last_message_at' => now(),
            ]);
        } else {
            $conversation = Conversation::findOrFail($conversationId);
        }

        $message = $conversation->messages()->create([
            'direction' => 'outbound',
            'type' => 'text',
            'content' => $validated['content'],
            'status' => 'sent',
        ]);

        $conversation->update(['last_message_at' => now()]);

        return response()->json([
            'message' => $message,
            'conversation_id' => $conversation->id
        ]);
    }
}
