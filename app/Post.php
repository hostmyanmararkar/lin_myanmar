<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Kyawnaingtun\Tounicode\TounicodeTrait;

class Post extends Model
{
    use TounicodeTrait;

    protected $table = 'posts';

    protected $fillable = [
        'post_owner', 'contract_type', 'title', 'type', 'hol', 'price', 'bedroom', 'bathroom', 'region', 'township', 'phone', 'imgs', 'specialPost', 'description',
    ];

    /**
     * These are the attributes to convert before saving.
     * To covert automatically from Non-Unicode to Unicode fonts
     * @var array
     */
    protected $convertable = [
        'post_owner', 'contract_type', 'title', 'type', 'hol', 'price', 'bedroom', 'bathroom', 'region', 'township', 'phone', 'specialPost', 'description',
    ];

    public function scopeType($query, $type)
    {
        return $query->where('type', $type);
    }
    public function scopeSpecial($query)
    {
        return $query->where(['specialPost' => 'Yes', 'soldout_post' => 0]);
    }
    public function scopeNormal($query)
    {
        return $query->where(['specialPost' => 'No', 'soldout_post' => 0]);
    }
    public function scopePrice($query, $price)
    {
        return $query->whereBetween('price', $price);
    }

}
