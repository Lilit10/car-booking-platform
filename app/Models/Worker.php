<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Worker extends Model
{
    protected $table = 'workers';
    protected $fillable = ['name', 'position_id'];

    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }
}
