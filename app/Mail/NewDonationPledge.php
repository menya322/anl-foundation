<?php

namespace App\Mail;

use App\Models\DonationPledge;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Sent to config('anl.notify_email') when someone pledges on /donate. */
class NewDonationPledge extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public DonationPledge $pledge) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New pledge: '.ugx($this->pledge->amount).' from '.$this->pledge->name,
            replyTo: [new Address($this->pledge->email, $this->pledge->name)],
        );
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.donation-pledge');
    }
}
