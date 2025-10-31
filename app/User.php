<?php

namespace App;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Kyawnaingtun\Tounicode\TounicodeTrait;

class User extends Authenticatable
{
    use Notifiable;
    use TounicodeTrait;

    protected $table = 'users';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        // 'name', 'email', 'phone', 'password', 'real_password', 'img', 'address'
        'name', 'email', 'phone', 'password', 'img', 'address',
    ];

    /**
     * These are the attributes to convert before saving.
     * To covert automatically from Non-Unicode to Unicode fonts
     * The attributes that should be hidden for arrays.
     * @var array
     */
    protected $convertable = [
        'name', 'address',
    ];
    protected $hidden = [
        'password', 'remember_token',
    ];

}
