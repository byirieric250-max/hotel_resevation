<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    protected $table = 'orders';

    protected $fillable = [
        'customer_id',
        'furniture_id',
        'quantity',
        'total_price',
        'status',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function furniture(): BelongsTo
    {
        return $this->belongsTo(Furniture::class);
    }
}
