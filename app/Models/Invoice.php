<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'number',
        'date',
        'status',
        'amount',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }

    /**
     * Update invoice total from items.
     */
    public function updateTotal(): void
    {
        $this->amount = $this->items()->sum('total');
        $this->saveQuietly();
    }

    /**
     * Generate invoice number: "00" + client_id + 3-digit counter
     */
    public static function generateInvoiceNumber(int $clientDatabaseId): string
    {
        // Get the client record
        $client = \App\Models\Client::find($clientDatabaseId);
        if (!$client) {
            throw new \Exception("Client not found for invoice generation.");
        }

        // Use the ERP-style client_id column
        $erpClientId = $client->client_id; // <-- your custom column

        // Count existing invoices for this client
        $counter = self::where('client_id', $clientDatabaseId)->count() + 1;

        // Pad ERP client ID to 3 digits
        $clientPadded = str_pad($erpClientId, 3, '0', STR_PAD_LEFT);

        // Pad counter to 3 digits
        $counterPadded = str_pad($counter, 3, '0', STR_PAD_LEFT);

        // Combine with "00" prefix
        return "00{$clientPadded}{$counterPadded}";
    }
    protected static function booted()
    {
        static::deleting(function ($invoice) {
            $invoice->items()->delete();
        });

        static::creating(function ($invoice) {
            // default amount
            if (!isset($invoice->amount)) {
                $invoice->amount = 0;
            }

            // auto-generate invoice number if not set
            if (empty($invoice->number) && $invoice->client_id) {
                $invoice->number = self::generateInvoiceNumber($invoice->client_id);
            }
        });
    }
}
