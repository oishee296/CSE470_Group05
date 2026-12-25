<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\DonationItem;
use Illuminate\Support\Facades\DB;

class Donation extends Model
{
    protected $fillable = [
        'user_id',
        'receipt_number',
        'donor_name',
        'donor_email',
        'donor_phone',
        'drop_off_location',
        'donation_date',
        'notes',
    ];

    protected $casts = [
        'donation_date' => 'date',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(DonationItem::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}