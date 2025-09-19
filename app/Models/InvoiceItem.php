<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvoiceItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_id',
        'description',
        'quantity',
        'unit_price',
        'total',
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    protected static function booted()
    {
        static::creating(function ($item) {
            $item->total = ($item->quantity ?? 0) * ($item->unit_price ?? 0);
        });

        static::updating(function ($item) {
            $item->total = ($item->quantity ?? 0) * ($item->unit_price ?? 0);
        });

        static::saved(function ($item) {
            $item->invoice->updateTotal();
        });

        static::deleted(function ($item) {
            $item->invoice->updateTotal();
        });
    }
}
