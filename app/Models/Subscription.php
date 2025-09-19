<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Models\Invoice;

class Subscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'start_date',
        'recurring_interval',
        'amount',
        'next_payment_date',
        'notes', // added
    ];

    protected $casts = [
        'start_date' => 'date',
        'next_payment_date' => 'date', // cast as Carbon
    ];

    // Relation to Client
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    // Relation to invoices of this subscription
    public function invoices()
    {
        return $this->hasMany(Invoice::class, 'client_id', 'client_id');
    }

    protected static function booted()
    {
        static::creating(function ($subscription) {
            // If next_payment_date is not set, default to start_date
            $subscription->next_payment_date = $subscription->next_payment_date ?? $subscription->start_date ?? now();
        });
    }

    // Attribute to check if subscription is due today
    public function getIsDueAttribute(): bool
    {
        return $this->next_payment_date?->isToday() ?? false;
    }

    /**
     * Calculate next payment date based on recurring interval
     */
    public function calculateNextPayment(): void
    {
        if (!$this->next_payment_date) {
            $this->next_payment_date = $this->start_date ?? now();
        }

        $next = match ($this->recurring_interval) {
            'weekly' => $this->next_payment_date->copy()->addWeek(),
            'monthly' => $this->next_payment_date->copy()->addMonth(),
            'quarterly' => $this->next_payment_date->copy()->addMonths(3),
            'yearly' => $this->next_payment_date->copy()->addYear(),
            default => $this->next_payment_date, // fallback in case ENUM value is invalid
        };

        $this->next_payment_date = $next;
        $this->saveQuietly();
    }
}
