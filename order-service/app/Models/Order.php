<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'customer_name', 'customer_email',
        'service_id', 'service_name', 'unit_price',
        'item_count', 'total_price', 'status',
    ];

    
    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}