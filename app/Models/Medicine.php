<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    protected $fillable = [
        'warehouse_id',
        'name',
        'classification',
        'manufacturer',
        'description',
        'photo'
    ];

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function batches()
    {
        return $this->hasMany(MedicineBatch::class);
    }
}
