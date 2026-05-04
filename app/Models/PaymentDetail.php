<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'donation_id', 
        'transaction_id', 
        'gateway', 
        'currency', 
        'status', 
        'raw_response'
    ];

    public function donation()
    {
        return $this->belongsTo(Donation::class);
    }
}

