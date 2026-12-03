<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ContactoRecibido extends Mailable
{
    public function __construct(public array $mensaje) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Nuevo mensaje de contacto: ' . $this->mensaje['asunto'],
            replyTo: [new Address($this->mensaje['email'], $this->mensaje['nombre'])],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.contacto_recibido');
    }
}
