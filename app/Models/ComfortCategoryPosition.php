<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class ComfortCategoryPosition extends Pivot
{
    protected $table = 'comfort_category_position';

    protected $fillable = [
        'comfort_category_id',
        'position_id',
    ];
}
