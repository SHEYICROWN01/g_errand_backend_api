<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RiderProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'vehicle_type',
        'plate_number',
        'license_number',
        'is_online', // <-- NEW: Add this field for rider status
        // --- New Verification Fields ---
        'license_image_url',
        'license_status',
        'license_rejection_reason',
        'vehicle_registration_image_url',
        'vehicle_registration_status',
        'vehicle_registration_rejection_reason',
        'passport_photo_url',
        'passport_photo_status',
        'passport_photo_rejection_reason',
        'nin',
        'nin_status',
        'nin_rejection_reason',
        'bvn',
        'bvn_status',
        'bvn_rejection_reason',
    ];

    /**
     * Get the user that owns the rider profile.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the rider documents associated with this rider profile.
     */
    public function riderDocuments(): HasMany
    {
        return $this->hasMany(RiderDocument::class);
    }
}