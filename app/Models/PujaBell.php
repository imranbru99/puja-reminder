<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PujaBell extends Model
{
    protected $table = 'puja_bells';

    protected $fillable = ['puja_name', 'next_on', 'deity', 'lamp_person', 'weekly', 'home_name', 'note'];

    protected $casts = ['next_on' => 'datetime', 'weekly' => 'boolean'];
}
