<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Invoice;

class InvoiceMail extends Mailable
{
    use Queueable, SerializesModels;

    public Invoice $invoice;
    public string $pdfPath;

    public function __construct(Invoice $invoice, string $pdfPath)
    {
        $this->invoice = $invoice;
        $this->pdfPath = $pdfPath;
    }

   public function build()
    {
        $formattedDate = $this->invoice->date->format('Y-m-d');

        return $this->from(config('mail.from.address'), config('mail.from.name'))
                    ->subject("Digital_Media_X_Rechnung_{$this->invoice->number}_{$formattedDate}")
                    ->markdown('emails.invoices.invoice')
                    ->attach($this->pdfPath)
                    ->withSwiftMessage(function ($message) {
                        $logoPath = public_path('images/logo.png');
                        $cid = $message->embed($logoPath);
                        $this->with(['logoCid' => $cid]);
                    })
                    ->with([
                        'invoice' => $this->invoice,
                    ]);
    }
}
