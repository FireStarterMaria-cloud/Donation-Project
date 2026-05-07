<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'donation_categories';
    
    protected $fillable = ['name', 'slug'];
}