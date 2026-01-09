<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Price extends Model
{
    protected $table = 'prices';

    protected $fillable  = [
      'name',
      'old_price',
      'price',
      'points',
    ];

    public $timestamps = true;
}
