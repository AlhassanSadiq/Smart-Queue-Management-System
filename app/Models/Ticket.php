<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = ['service_id', 'ticket_number', 'status'];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
