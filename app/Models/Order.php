<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Order extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'tracking_id',
        'user_id',
        'rider_id',
        'status',
        'total_amount',
        'pickup_address',
        'delivery_address',
        'assigned_at',
        'completed_at',
        'cancelled_at',
        'item_description',
        'quantity',
        'recipient_name',
        'recipient_phone',
        'payment_by',
        'payment_method',
        'package_image_url',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'total_amount' => 'decimal:2',
        'assigned_at' => 'datetime',
        'completed_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    /**
     * Get the customer (user) who placed the order.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the rider assigned to the order.
     */
    public function rider(): BelongsTo
    {
        return $this->belongsTo(User::class, 'rider_id');
    }

    /**
     * The riders who have declined this order.
     * @return BelongsToMany
     */
    public function declinedRiders(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'order_rider_declined', 'order_id', 'rider_id');
    }
}