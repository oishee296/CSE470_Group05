<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DonationOperation extends Model
{
    protected $table = 'donation_operations';

    protected $fillable = [
        'donor_name',
        'donation_type',
        'resource_name',
        'quantity',
        'donation_date',
        'status',
    ];

    protected $casts = [
        'donation_date' => 'date',
    ];
}
