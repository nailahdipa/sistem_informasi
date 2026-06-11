<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VerifikasiDokumenMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;


    /*
    |--------------------------------
    | CONSTRUCTOR
    |--------------------------------
    */

    public function __construct($data)
    {
        $this->data = $data;
    }


    /*
    |--------------------------------
    | BUILD EMAIL
    |--------------------------------
    */

    public function build()
    {
        return $this->subject('Hasil Verifikasi Dokumen')
        ->view('emails.verifikasi_dokumen');
    }
}