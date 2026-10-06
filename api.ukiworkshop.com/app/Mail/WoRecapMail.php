<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class WoRecapMail extends Mailable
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
        return $this->subject("Rekap Tagihan Service")
                    //->attach($this->data->print_url, [
                    //    'as' => 'Work Order Facture Recap '.$this->data->no.'.pdf', 
                    //    'mime' => 'application/pdf'
                    //])
                    ->view('mails.wo_recap', ["data" => $this->data]);
    }
}
