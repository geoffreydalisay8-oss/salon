<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'service_id',
        'customer_name',
        'customer_phone',
        'schedule_at',
        'total_price',
        'payment_status',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}