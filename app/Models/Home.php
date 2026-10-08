<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\AsStringable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Home extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'url',
        'image',
    ];

    protected $casts = [
        'description' => AsStringable::class,
    ];

    public function images(): MorphMany
    {
        return $this->morphMany(Image::class, 'imageable');
    }

    protected static function booted(): void
    {
        static::deleting(function (Home $home): void {
            $home->images()->get()->each(function (Image $image): void {
                $image->deleteFile();
                $image->delete();
            });
        });
    }
}
