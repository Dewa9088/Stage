<?php

namespace App\Mail;

use App\Models\Candidature;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Contracts\Queue\ShouldQueue;

class CandidatureRefuseeMail extends Mailable
{
    use Queueable, SerializesModels;

     public function __construct(public Candidature $candidature) {}

    public function build()
    {
        return $this->subject('Candidature refusée')
            ->view('emails.candidature_refusee');
    }
}
