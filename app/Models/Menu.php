<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'uri',
        'icon',
        'order_id',
    ];

    public function scopeOrder(Builder $query): Builder
    {
        return $query->orderBy('order_id');
    }
}
