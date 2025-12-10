<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Schedule extends Model
{
    use SoftDeletes;

    protected $fillable = ['title', 'show_day', 'ticket_id', 'location'];

public function ticket()
{
    return $this->belongsTo(Ticket::class, 'ticket_id')->where('actived', 1);
}

public function payments()
{
    return $this->hasMany(Payment::class);
}

}
