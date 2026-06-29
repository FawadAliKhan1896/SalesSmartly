<?php

namespace App\Http\Controllers;

use App\Models\WhatsappAccount;
use Illuminate\Http\Request;

class WhatsappAccountController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'provider' => 'required|string|in:official,twilio,gupshup',
            'credentials' => 'required|array',
        ]);

        WhatsappAccount::create([
            'name' => $validated['name'],
            'provider' => $validated['provider'],
            'credentials' => $validated['credentials'],
            'status' => 'active',
            'user_id' => auth()->id(),
        ]);

        return redirect()->back()->with('success', 'WhatsApp account connected successfully.');
    }

    public function destroy(WhatsappAccount $account)
    {
        $account->delete();
        return redirect()->back()->with('success', 'WhatsApp account removed successfully.');
    }
}
