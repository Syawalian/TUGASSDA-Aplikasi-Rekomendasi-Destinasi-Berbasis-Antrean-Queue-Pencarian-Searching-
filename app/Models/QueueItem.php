<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QueueItem extends Model
{
    protected $table = 'queues';

    protected $fillable = [
        'destination_id',
        'user_id',
        'user_name',
        'status'
    ];

    public function destination()
    {
        return $this->belongsTo(Destination::class, 'destination_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
