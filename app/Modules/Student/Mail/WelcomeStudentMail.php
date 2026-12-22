<?php

namespace App\Modules\Student\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WelcomeStudentMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct()
    {
        //
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'WelcomeStudent',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.Student.WelcomeStudent',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
