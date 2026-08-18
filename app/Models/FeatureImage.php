<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/** @property-read string|null $url */
class FeatureImage extends Model
{
    use HasFactory;

    protected $fillable = ['quote', 'path', 'alt'];

    protected function url(): Attribute
    {
        return Attribute::get(fn (): ?string => filled($this->path)
            ? Storage::disk('public')->url($this->path)
            : null);
    }

    protected static function booted(): void
    {
        static::updated(function (FeatureImage $featureImage): void {
            $oldPath = $featureImage->getOriginal('path');

            if ($featureImage->wasChanged('path') && filled($oldPath)) {
                Storage::disk('public')->delete($oldPath);
            }
        });

        static::deleting(function (FeatureImage $featureImage): void {
            if (filled($featureImage->path)) {
                Storage::disk('public')->delete($featureImage->path);
            }
        });
    }
}
