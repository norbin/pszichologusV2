<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * @property-read string $canonical_url
 * @property-read string $full_path
 */
class Image extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'path',
    ];

    public function imageable(): MorphTo
    {
        return $this->morphTo();
    }

    /*
    public function getFullPathAttribute()
    {
        return $this->path.$this->name;
    }
    public function getCanonicalUrlAttribute()
    {
        return config('app.url').'/storage/'.$this->getFullPathAttribute();
    }
    */

    public function fullPath(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->path.$this->name,
        );
    }

    protected function canonicalUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => config('app.url').'/storage/'.$this->full_path,
        );
    }
}
