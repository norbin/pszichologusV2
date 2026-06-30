<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * @property-read string $canonical_url
 * @property-read string $full_path
 * @property-read string $url
 */
class Image extends Model
{
    use HasFactory;

    public const DISK = 'public';

    protected $fillable = [
        'name',
        'path',
    ];

    /**
     * @return array{path: string, name: string}
     */
    public static function attributesFromFullPath(string $fullPath): array
    {
        return [
            'path' => Str::finish(Str::beforeLast($fullPath, '/'), '/'),
            'name' => Str::afterLast($fullPath, '/'),
        ];
    }

    public function imageable(): MorphTo
    {
        return $this->morphTo();
    }

    public function fullPath(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->path.$this->name,
        );
    }

    protected function url(): Attribute
    {
        return Attribute::make(
            get: fn () => Storage::disk(self::DISK)->url($this->full_path),
        );
    }

    protected function canonicalUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->url,
        );
    }

    public function deleteFile(): bool
    {
        return Storage::disk(self::DISK)->delete($this->full_path);
    }
}
