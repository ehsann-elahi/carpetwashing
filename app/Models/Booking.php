<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $table = 'bookings';

    protected $fillable = [
        'payment_type',
        'date',
        'time_slot',
        'name',
        'email',
        'phone',
        'address',
        'message',
        'service_names',
        'status'
    ];

    public $timestamps = true;

}
