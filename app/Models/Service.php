<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    protected $fillable = [
        'service_name',
        'price',
        'duration',
        'description'
    ];

    /**
     * Ensure price is always treated as a number.
     */
    protected $casts = [
        'price' => 'decimal:2',
    ];

    /**
     * Relationship: One service can have many appointments.
     */
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }
}