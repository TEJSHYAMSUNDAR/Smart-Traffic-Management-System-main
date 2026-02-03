<?php

namespace App\Mail;

use App\Models\Fine;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class FinePaymentConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public $fine;

    // Constructor to inject fine details into the mail
    public function __construct(Fine $fine)
    {
        $this->fine = $fine;
    }

    public function build()
    {
        return $this->view('emails.fine_payment_confirmation')
                    ->with([
                        'vehicle_number' => $this->fine->vehicle_number,
                        'fine_amount' => $this->fine->fine_amount,
                    ]);
    }
}

