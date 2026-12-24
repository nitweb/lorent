<?php

namespace App\Mail;

use App\Models\Order;
use App\Services\InvoicePdf;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class NewOrderMail extends Mailable
{
    public function __construct(public Order $order) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'New order #'.$this->order->number.' · ৳'.number_format($this->order->total));
    }

    public function content(): Content
    {
        return new Content(view: 'emails.new-order');
    }

    /** @return list<Attachment> */
    public function attachments(): array
    {
        return [
            Attachment::fromData(fn () => app(InvoicePdf::class)->render($this->order), 'invoice-'.$this->order->number.'.pdf')
                ->withMime('application/pdf'),
        ];
    }
}
