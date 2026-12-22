<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    // Show the contact form
    public function show()
    {
        return view('contact');
    }

    // Handle form submission and send email to the admin (V9)
    public function send(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'regex:/^[^\r\n]+$/'],
            'email' => ['required', 'string', 'max:255', 'email:strict', 'regex:/^[^\r\n]+$/'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        // The application is the sender; the visitor is only the Reply-To address.
        Mail::raw($validated['message'], function ($message) use ($validated) {
            $message->to(config('mail.admin_address'))
                    ->from(config('mail.from.address'), config('mail.from.name'))
                    ->replyTo($validated['email'], $validated['name'])
                    ->subject('New Contact Form Submission');
        });

        return redirect()->route('contact.show')->with('success', 'Your message has been sent!');
    }
}
