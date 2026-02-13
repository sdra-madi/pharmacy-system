<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    protected $fillable = [
        'user_id',
        'worktime_from',
        'worktime_to',
        'workdayes'
    ];

    // المستودع يعود لمستخدم
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // المستودع لديه أدوية
    public function medicines()
    {
        return $this->hasMany(Medicine::class);
    }

    // لديه طلبات واردة
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
