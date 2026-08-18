<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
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
    /*
        protected function uri(): Attribute
        {
            return Attribute::make(
                get: fn (?string $value): ?string => $this->normalizeAdminUri($value),
                set: fn (?string $value): ?string => $this->normalizeAdminUri($value),
            );
        }

        private function normalizeAdminUri(?string $uri): ?string
        {
            if ($uri === null) {
                return null;
            }

            return match (true) {
                $uri === 'admin' => 'back_admin',
                $uri === '/admin' => '/back_admin',
                str_starts_with($uri, 'admin/') => 'back_admin/'.substr($uri, strlen('admin/')),
                str_starts_with($uri, '/admin/') => '/back_admin/'.substr($uri, strlen('/admin/')),
                default => $uri,
            };
        }
    */
}
