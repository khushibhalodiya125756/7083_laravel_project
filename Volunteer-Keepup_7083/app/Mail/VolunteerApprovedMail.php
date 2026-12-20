<?php

namespace App\Mail;

use App\Models\Volunteer;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class VolunteerApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Volunteer $volunteer) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Welcome to Volunteer Keepup! Your Profile Is Active ('.$this->volunteer->volunteer_code.')',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.volunteer_approved',
        );
    }
}
