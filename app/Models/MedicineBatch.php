<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicineBatch extends Model
{
     protected $fillable = [
        'medicine_id',
        'batch_number',
        'expiry_date',
        'price',
        'quantity',
        'minimum_order_quantity'
    ];

    public function medicine()
    {
        return $this->belongsTo(Medicine::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
