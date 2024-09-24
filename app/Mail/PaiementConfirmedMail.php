<?php
namespace App\Mail;

use App\Models\Customize;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Contracts\Queue\ShouldQueue;

class PaiementConfirmedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $paiement;
    public $personnel;
    public $customize;

    /**
     * Create a new message instance.
     */
    public function __construct($paiement, $personnel)
    {
        // On passe le paiement et le personnel au constructeur
        $this->paiement = $paiement;
        $this->personnel = $personnel;
        // Récupérer les données de personnalisation
        $this->customize = Customize::latest()->first(); // Récupère le dernier enregistrement
    }


    public function build()
{
    return $this->subject('Confirmation de Paiement')
                ->view('emails.paiement-confirmed')
                ->with([
                    'paiement' => $this->paiement,
                    'personnel' => $this->personnel,
                    'customize' => $this->customize, // Utilisez la propriété directement
                ]);
}

}
