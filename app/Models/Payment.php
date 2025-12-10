<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'order_id',
        'schedule_id',
        'qty',
        'total',
        'status',
    ];

public function schedule()
{
    return $this->belongsTo(Schedule::class);
}
}
