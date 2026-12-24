<?php

namespace App\Mail;

use App\Models\ContactMessage;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ContactMessageMail extends Mailable
{
    public function __construct(public ContactMessage $contact) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: filled($this->contact->email) ? [new Address($this->contact->email, $this->contact->name)] : [],
            subject: 'Contact message: '.$this->contact->topic,
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.contact-message');
    }
}
