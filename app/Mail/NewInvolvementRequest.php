<?php

namespace App\Mail;

use App\Models\InvolvementRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewInvolvementRequest extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public InvolvementRequest $involvementRequest) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New '.strtolower($this->involvementRequest->type->label()).': '.$this->involvementRequest->name,
            replyTo: [new Address($this->involvementRequest->email, $this->involvementRequest->name)],
        );
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.involvement-request');
    }
}
