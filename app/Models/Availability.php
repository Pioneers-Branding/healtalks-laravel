<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Availability extends Model
{
    protected $table = 'availability';

    public $timestamps = false;

    protected $fillable = ['therapist_slug', 'weekday', 'start_time', 'end_time'];
}
