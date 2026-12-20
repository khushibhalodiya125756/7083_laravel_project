<?php

namespace App\Mail;

use App\Models\Event;
use App\Models\EventAssignment;
use App\Models\Volunteer;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EventAssignedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Volunteer $volunteer,
        public Event $event,
        public EventAssignment $assignment,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Shift Assignment: '.$this->event->title.' ('.$this->event->event_date->format('M d, Y').')',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.event_assigned',
        );
    }
}
