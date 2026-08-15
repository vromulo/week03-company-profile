<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function submit(Request $request)
    {
        // Validate the incoming request
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => ['required', 'string', 'regex:/^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$/'],
            'phone'   => ['required', 'string', 'regex:/^[0-9]{3} [0-9]{3} [0-9]{4}$/'],
            'subject' => 'required|string',
            'message' => 'required|string|max:2000',
        ], [
            // Custom error messages
            'email.regex' => 'Please enter a valid email address (e.g., juan@example.com).',
            'phone.regex' => 'The phone number must be exactly 10 digits in the format: 917 000 0000.',
        ]);

        // If validation passes, process the contact form here.
        // For example: Mail::to('hello@solaracoffee.ph')->send(...);

        // Return a JSON response if you are submitting via AJAX/Alpine.js
        return response()->json([
            'success' => true,
            'message' => 'Your message has been sent successfully!'
        ]);
    }
}