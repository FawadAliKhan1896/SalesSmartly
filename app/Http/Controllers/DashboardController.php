<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Contact;
use App\Models\Conversation;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Date ranges
        $now = now();
        $startOfMonth = $now->copy()->startOfMonth();
        $startOfLastMonth = $now->copy()->subMonth()->startOfMonth();
        $endOfLastMonth = $now->copy()->subMonth()->endOfMonth();

        // 1. Message Trend
        $currentMonthMessages = Message::whereBetween('created_at', [$startOfMonth, $now])->count();
        $lastMonthMessages = Message::whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])->count();
        $messageTrend = $this->calculateTrend($currentMonthMessages, $lastMonthMessages);

        // 2. Leads Trend
        $currentMonthLeads = Contact::where('status', '!=', 'Lost')
            ->whereBetween('created_at', [$startOfMonth, $now])->count();
        $lastMonthLeads = Contact::where('status', '!=', 'Lost')
            ->whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])->count();
        $leadsTrend = $this->calculateTrend($currentMonthLeads, $lastMonthLeads);

        // 3. Conversation Trend
        $currentMonthConvs = Conversation::whereBetween('created_at', [$startOfMonth, $now])->count();
        $lastMonthConvs = Conversation::whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])->count();
        $convTrend = $this->calculateTrend($currentMonthConvs, $lastMonthConvs);

        // 4. Response Time (Mocking logic for now but keeping it dynamic-ish)
        // In a real app, you'd calculate average diff between inbound and outbound
        $avgResponseTime = 1.2; // minutes
        $lastResponseTime = 1.5; // minutes
        $rtTrend = $this->calculateTrend($lastResponseTime, $avgResponseTime); // Swap for 'down is good' logic

        $stats = [
            [
                'name' => 'Total Messages',
                'value' => number_format(Message::count()),
                'change' => ($messageTrend['direction'] === 'up' ? '+' : '-') . $messageTrend['value'] . '%',
                'trend' => $messageTrend['direction'],
                'icon' => 'MessageSquare'
            ],
            [
                'name' => 'Active Leads',
                'value' => number_format(Contact::where('status', '!=', 'Lost')->count()),
                'change' => ($leadsTrend['direction'] === 'up' ? '+' : '-') . $leadsTrend['value'] . '%',
                'trend' => $leadsTrend['direction'],
                'icon' => 'Users'
            ],
            [
                'name' => 'Conversations',
                'value' => number_format(Conversation::count()),
                'change' => ($convTrend['direction'] === 'up' ? '+' : '-') . $convTrend['value'] . '%',
                'trend' => $convTrend['direction'],
                'icon' => 'TrendingUp'
            ],
            [
                'name' => 'Response Time',
                'value' => $avgResponseTime . 'm',
                'change' => ($rtTrend['direction'] === 'up' ? '-' : '+') . $rtTrend['value'] . '%', // Negative change is good for time
                'trend' => 'up', // 'up' in UI usually implies good/green
                'icon' => 'Clock'
            ],
        ];

        $recentConversations = Conversation::with(['contact'])
            ->orderBy('last_message_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($conv) {
                return [
                    'id' => $conv->id,
                    'name' => $conv->contact->name,
                    'lastMessage' => $conv->messages()->latest()->first()?->content ?? 'No messages',
                    'time' => $conv->last_message_at?->diffForHumans() ?? 'N/A',
                    'unread' => $conv->messages()->where('direction', 'inbound')->whereNull('read_at')->count(),
                ];
            });

        return Inertia::render('Dashboard', [
            'stats' => $stats,
            'recentConversations' => $recentConversations,
        ]);
    }

    private function calculateTrend($current, $last)
    {
        if ($last == 0) return ['value' => $current > 0 ? 100 : 0, 'direction' => 'up'];
        
        $diff = (($current - $last) / $last) * 100;
        return [
            'value' => abs(round($diff, 1)),
            'direction' => $diff >= 0 ? 'up' : 'down'
        ];
    }
}
