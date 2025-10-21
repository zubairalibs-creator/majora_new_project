<?php

namespace App\Http\Controllers\Admin;

use App\Models\Newsletter;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;

class NewsletterController extends Controller
{
    // Show all subscribers
    public function index()
    {
        $subscribers = Newsletter::latest()->get();
        return view('admin-panel.newsletters.index', compact('subscribers'));
    }

    // Delete subscriber
    public function destroy($id)
    {
        $subscriber = Newsletter::findOrFail($id);
        $subscriber->delete();

        return redirect()->route('admin.newsletter.index')->with('success', 'Subscriber removed successfully.');
    }

    // Send update email to all subscribers
    public function sendMail()
    {
        $subscribers = Newsletter::pluck('email')->toArray();

        foreach ($subscribers as $email) {
            Mail::raw('We have an exciting new update on our website! Visit now to explore.', function ($message) use ($email) {
                $message->to($email)
                    ->subject('Website Update Notification');
            });
        }

        return back()->with('success', 'Update emails sent to all subscribers.');
    }
}
