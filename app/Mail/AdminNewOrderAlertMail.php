<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminNewOrderAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    public Order $order;

    public function __construct(Order $order)
    {
        $this->order = $order->load(['items.product']);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '⚡ NEW ORDER #' . $this->order->order_number . ' (৳' . number_format($this->order->grand_total, 2) . ') — Dispatch Alert',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.admin-new-order',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
