<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ComfortCategory extends Model
{
    protected $table = 'comfort_categories';
    protected $fillable = ['name'];

    public function positions(): BelongsToMany
    {
        return $this->belongsToMany(Position::class, 'comfort_category_position');
    }

    public function cars(): HasMany
    {
        return $this->hasMany(Car::class);
    }
}
