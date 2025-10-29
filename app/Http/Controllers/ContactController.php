<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        // ✅ Validate fields
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email',
            'phone'      => 'nullable|string|max:20',
            'message'    => 'required|string',
        ]);

        // ✅ Admin email (change this to your actual email)
        $adminEmail = 'abdullahkhanstft@gmail.com';

        // ✅ Prepare data for email
        $mailData = [
            'subject' => 'New Contact Form Message',
            'from_name' => $validated['first_name'] . ' ' . $validated['last_name'],
            'from_email' => $validated['email'],
            'phone' => $validated['phone'] ?? 'N/A',
            'message_body' => $validated['message'],
        ];

        // ✅ Send email (no storing)
        Mail::send('emails.contact', $mailData, function ($message) use ($mailData, $adminEmail) {
            $message->to($adminEmail)
                    ->subject($mailData['subject'])
                    ->replyTo($mailData['from_email'], $mailData['from_name']);
        });

        // ✅ Redirect with success
        return back()->with('success', '✅ Your message has been sent successfully!');
    }
}
