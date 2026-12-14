<?php

namespace App\Mail;

use App\Models\Promocion;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CuponBienvenidaMail extends Mailable
{
    use Queueable, SerializesModels;

    public ?Promocion $promocion;
    public bool $esDifusion;

    /**
     * Create a new message instance.
     */
    public function __construct(?Promocion $promocion = null, bool $esDifusion = false)
    {
        $this->promocion = $promocion;
        $this->esDifusion = $esDifusion;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        if ($this->promocion) {
            $pct = rtrim(rtrim(number_format((float) $this->promocion->descuento_porcentaje, 2, '.', ''), '0'), '.');
            $subject = $this->esDifusion
                ? "🎁 Cupón exclusivo {$this->promocion->codigo_cupon} ({$pct}% OFF) | Tenebrios Gold"
                : "🎉 ¡Bienvenido a Tenebrios Gold! Aquí tienes tu cupón {$this->promocion->codigo_cupon} ({$pct}% OFF)";
        } else {
            $subject = '🐛 ¡Bienvenido al boletín oficial de Tenebrios Gold - BIO-GEST!';
        }

        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.cupon_bienvenida',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
