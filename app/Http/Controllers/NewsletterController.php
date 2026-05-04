<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255',
        ]);

        // Uniform response prevents email enumeration: identical reply whether new or already subscribed
        $already = Subscriber::where('email', $request->email)->exists();

        if (!$already) {
            Subscriber::create([
                'email' => $request->email,
                'is_active' => true,
                'subscribed_at' => now(),
                'unsubscribe_token' => Str::uuid(),
                'ip_address' => $request->ip(),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Thank you for subscribing!',
        ]);
    }
}
