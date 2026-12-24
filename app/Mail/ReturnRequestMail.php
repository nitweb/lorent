<?php

namespace App\Mail;

use App\Models\OrderReturn;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ReturnRequestMail extends Mailable
{
    public function __construct(public OrderReturn $return) {}

    public function envelope(): Envelope
    {
        $state = match ($this->return->status) {
            'approved' => 'approved',
            'rejected' => 'rejected',
            default => 'received',
        };

        return new Envelope(subject: $this->return->type_label.' request '.$this->return->number.' '.$state);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.return-request');
    }
}
