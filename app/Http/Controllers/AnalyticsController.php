<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Contact;
use App\Models\Conversation;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AnalyticsController extends Controller
{
    public function index()
    {
        // Daily messages for the last 7 days
        $dailyMessages = Message::select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->map(fn($item) => [
                'name' => Carbon::parse($item->date)->format('D'),
                'total' => $item->count
            ]);

        $stats = [
            'total_messages' => Message::count(),
            'total_contacts' => Contact::count(),
            'active_conversations' => Conversation::count(),
            'conversion_rate' => Contact::where('status', 'Won')->count() > 0 
                ? round((Contact::where('status', 'Won')->count() / Contact::count()) * 100, 1) 
                : 0,
        ];

        return Inertia::render('Analytics/Index', [
            'dailyMessages' => $dailyMessages,
            'stats' => $stats,
        ]);
    }
}
