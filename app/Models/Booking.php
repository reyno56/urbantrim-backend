<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [

    'user_id',

    'barber_id',

    'service',

    'stylist',

    'booking_date',

    'booking_time',

    'total_price',

    'payment_method',

    'status',

];}