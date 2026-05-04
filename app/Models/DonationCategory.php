<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DonationCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 
        'slug', 
        'description'
    ];

    // Relationship: One category can belong to many campaigns
    public function campaigns()
    {
        return $this->belongsToMany(Campaign::class, 'campaign_donation_category');
    }
}
