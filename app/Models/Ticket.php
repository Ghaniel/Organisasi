<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ticket extends Model
{
    use SoftDeletes;

    protected $fillable = ['title', 'poster', 'category', 'price', 'actived'];

    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'ticket_id', 'id');
    }

}
