<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Link extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'url',
        'linkable_id',
        'linkable_type',
    ];

    public function linkable(): MorphTo
    {
        return $this->morphTo();
    }
}
