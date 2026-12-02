<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SevaShift extends Model
{
    protected $table = 'seva_shifts';

    protected $fillable = ['volunteer', 'shift_on', 'duty', 'temple_name', 'confirmed', 'hours', 'note'];

    protected $casts = ['shift_on' => 'date', 'confirmed' => 'boolean'];
}
