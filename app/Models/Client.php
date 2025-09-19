<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{

    protected static function booted()
    {
        static::creating(function ($client) {
            if (!$client->client_id) {
                $lastClientId = Client::max('client_id'); // get highest client_id
                $client->client_id = $lastClientId ? $lastClientId + 1 : 800;
            }
        });
    }
    //
        use HasFactory;

         // Add this property to allow mass assignment
       protected $fillable = [
    'client_id',
    'name',
    'email',
    'phone',
    'company',
    'notes',
    'category',
    'street',
    'house_number',
    'zip',
    'city',
    'region',
    'language', // <-- new field
];


    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function contracts()
    {
        return $this->hasMany(Contract::class);
    }

    public function offers()
    {
        return $this->hasMany(Offer::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }
}
