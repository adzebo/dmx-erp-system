<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Subscription;
use App\Models\Invoice;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Mail\InvoiceMail;
use Mpdf\Mpdf;
use Illuminate\Support\Facades\Log;

class GenerateSubscriptionInvoices extends Command
{
    protected $signature = 'subscriptions:generate-invoices';
    protected $description = 'Generate invoices for subscriptions when payment is due';

    public function handle()
    {
        $today = Carbon::today();

        Log::info('Starting subscription invoice generation');

        $subscriptions = Subscription::where('next_payment_date', '<=', $today)
            ->with('client')
            ->get();

        if ($subscriptions->isEmpty()) {
            Log::info('No subscriptions due today.');
            $this->info('No subscriptions due today.');
            return 0;
        }

        $clientCounters = [];

        foreach ($subscriptions as $sub) {
            $clientId = $sub->client->client_id;

            // Initialize last counter for this client
            if (!isset($clientCounters[$clientId])) {
                $lastInvoice = Invoice::where('client_id', $sub->client_id)
                    ->where('number', 'like', sprintf('00%03d%%', $clientId))
                    ->orderBy('id', 'desc')
                    ->first();

                $clientCounters[$clientId] = $lastInvoice
                    ? intval(substr($lastInvoice->number, -3))
                    : 0;
            }

            // Increment counter
            $clientCounters[$clientId]++;
            $counter = $clientCounters[$clientId];

            $invoiceNumber = sprintf('00%03d%03d', $clientId, $counter);

            // Create invoice
            $invoice = Invoice::create([
                'client_id' => $sub->client_id,
                'number' => $invoiceNumber,
                'date' => now(),
                'status' => 'pending',
                'amount' => $sub->amount,
            ]);

            // Paths
            $logoPath = public_path('images/logo_wide.png');
            $pdfPath = storage_path("app/invoices/invoice_{$invoice->id}.pdf");

            // Render footer
            $footerHtml = view('invoices.footer_pdf', ['invoice' => $invoice])->render();

            // Render main invoice HTML
            $html = view('invoices.invoice_pdf', [
                'invoice' => $invoice,
                'client'  => $sub->client,
                'items'   => [
                    [
                        'description' => 'Monatliches Abonnement',
                        'qty' => 1,
                        'price' => $sub->amount,
                    ],
                ],
            ])->render();

            // Generate PDF
            $mpdf = new Mpdf([
                'format' => 'A4',
                'margin_left' => 15,
                'margin_right' => 15,
                'margin_top' => 20,      // leave space for logo
                'margin_bottom' => 30,
                'margin_header' => 0,
                'margin_footer' => 15,
            ]);

            // Footer
            $mpdf->SetHTMLFooter($footerHtml, 'O'); // outside, bottom

            // Main content
            $mpdf->WriteHTML($html);

            // Absolute logo placement (top-right)
            $mpdf->Image(
                $logoPath,
                150,    // X position
                12,     // Y position
                40,     // Width
                0,      // Height auto
                'png',
                '',
                true,
                false,
                false,
                false,
                'T'
            );

            // Save PDF
            $mpdf->Output($pdfPath, \Mpdf\Output\Destination::FILE);

            // Send email
            try {
                Mail::to($sub->client->email)
                    ->send((new InvoiceMail($invoice, $pdfPath))
                        ->subject("Digital_Media_X_Rechnung_{$invoice->number}_{$invoice->date->format('Y-m-d')}")
                        ->from('info@digitalmediax.de', 'Digital Media X')
                    );
                Log::info("Invoice {$invoice->number} emailed to {$sub->client->email}");
            } catch (\Exception $e) {
                Log::error("Failed to send invoice {$invoice->number} to {$sub->client->email}: " . $e->getMessage());
            }

            // Update next payment
            $sub->calculateNextPayment();

            $this->info("Invoice {$invoice->number} generated for client {$sub->client->name}.");
        }

        $this->info('All subscription invoices processed successfully.');
        return 0;
    }
}
