<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Credit extends Model
{
    protected $fillable = [
    	'name', 'phone', 'credit_points'
    ];
}
