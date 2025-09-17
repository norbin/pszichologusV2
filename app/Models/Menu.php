<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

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

    protected static function booted()
    {
        static::saved(function () {
            static::refreshMenuCache();
        });

        static::deleted(function () {
            static::refreshMenuCache();
        });
    }

    protected static function refreshMenuCache()
    {
        Cache::forget('menus');
        Cache::forever('menus', static::orderBy('order_id')->get());
    }
}
