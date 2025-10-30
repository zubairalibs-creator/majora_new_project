<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;

class FeedbackController extends Controller
{
    // Show form + feedback list
    public function index()
    {
        $feedbacks = Feedback::latest()->take(10)->get(); // show last 10
        return view('home.feedback', compact('feedbacks'));
    }

    // Store feedback
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'rating' => 'required|integer|min:1|max:5',
            'message' => 'required|string|max:1000',
        ]);

        $feedback = Feedback::create($request->only(['name', 'email', 'rating', 'message']));

        // (Optional) Send email to admin
        Mail::raw("New feedback received from {$feedback->name} ({$feedback->email}):\n\nRating: {$feedback->rating}\nMessage: {$feedback->message}", function ($mail) {
            $mail->to('ukashakhan7198@gmail.com')
                 ->subject('New Feedback Received');
        });

        return redirect()->back()->with('success', 'Thank you for your feedback!');
    }
}
