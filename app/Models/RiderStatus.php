<?php

// 📁 app/Models/RiderStatus.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiderStatus extends Model
{
    use HasFactory;

    protected $fillable = [
        'rider_id',
        'is_online',
    ];

    /**
     * Get the rider associated with this status entry.
     */
    public function rider(): BelongsTo
    {
        return $this->belongsTo(User::class, 'rider_id');
    }
}

