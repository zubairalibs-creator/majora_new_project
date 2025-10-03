<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\User;

class NewEmployeeMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $plainPassword;

    public function __construct(User $user, string $plainPassword)
    {
        $this->user = $user;
        $this->plainPassword = $plainPassword;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your account has been created',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.new_employee',
            with: [
                'name'     => $this->user->name,
                'email'    => $this->user->email,
                'password' => $this->plainPassword,
                'loginUrl' => url('/login'),
            ]
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
