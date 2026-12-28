<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimeOff extends Model
{
    protected $table = 'time_off';

    public $timestamps = false;

    protected $fillable = ['therapist_slug', 'starts_at', 'ends_at', 'note'];

    protected $casts = ['starts_at' => 'datetime', 'ends_at' => 'datetime'];
}
