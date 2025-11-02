<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RequiredDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'is_required',
        'description',
    ];

    /**
     * Get the rider documents that fulfill this requirement.
     */
    public function riderDocuments(): HasMany
    {
        return $this->hasMany(RiderDocument::class);
    }
}