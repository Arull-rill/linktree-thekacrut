<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use Illuminate\Http\Request;

class SubscriberController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'unique:subscribers,email'],
        ], [
            'email.unique' => 'Email ini udah terdaftar.',
        ]);

        Subscriber::create($validated);

        return back()->with('success', 'Makasih udah sign up! 🖤');
    }
}
