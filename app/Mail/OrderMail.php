<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderMail extends Mailable
{
    use Queueable, SerializesModels;

    public $booking;
    public $isAdmin;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($booking, $isAdmin = false)
    {
        $this->booking = $booking;
        $this->isAdmin = $isAdmin;
    }


    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        if ($this->isAdmin) {
            return $this->subject('New Order Placed')
                ->view('admin.email.order')
                ->with([
                    'booking' => $this->booking,
                ]);
        } else {
            return $this->subject('Order Placed')
                ->view('front.email.order')
                ->with([
                    'booking' => $this->booking,
                ]);
        }
    }
}
