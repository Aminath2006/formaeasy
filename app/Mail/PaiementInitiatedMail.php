<?php

namespace App\Mail;

use App\Models\Customize;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class PaiementInitiatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $paiement;
    public $personnel;

    public function customize () {
        $customize = Customize::all()->last();
        return $customize;
    }
    /**
     * Create a new message instance.
     *
     * @return void
     */

    public function __construct($paiement, $personnel)
    {
        $this->paiement = $paiement;
        $this->personnel = $personnel;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Confirmation de Paiement')
                    ->view('emails.paiement_initiated',['customize' => $this->customize()]);
    }
}
