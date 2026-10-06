<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SoRecapMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject("Rekap Tagihan Pembelian Sparepart ")
                    ->attach($this->data->print_url, [
                        'as' => 'Sales Order Facture Recap '.$this->data->no.'.pdf', 
                        'mime' => 'application/pdf'
                    ])
                    ->view('mails.so_recap', ["data" => $this->data]);
    }
}
