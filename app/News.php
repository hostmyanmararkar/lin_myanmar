<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Kyawnaingtun\Tounicode\TounicodeTrait;

class News extends Model
{
    use TounicodeTrait;

    protected $table = 'news';

    protected $fillable = ['title', 'category', 'image', 'body'];

    /**
     * These are the attributes to convert before saving.
     * To covert automatically from Non-Unicode to Unicode fonts
     * @var array
     */
    protected $convertable = ['title','body'];
    
}