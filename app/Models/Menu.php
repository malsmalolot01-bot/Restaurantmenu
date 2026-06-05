<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = [
        'menu_code',
        'food_name',
        'category',
        'price',
        'food_image'
    ];

    protected $table = 'menus';
}
