<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\AsStringable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Support\Str;
use Spatie\Sitemap\Contracts\Sitemapable;
use Spatie\Sitemap\Tags\Url;

class Page extends Model implements Sitemapable
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'content',
        'link',
        'published',
    ];

    protected function casts(): array
    {
        return [
            'published' => 'boolean',
            'content' => AsStringable::class,
        ];
    }

    public function images(): MorphMany
    {
        return $this->morphMany(Image::class, 'imageable');
    }

    public function links(): MorphMany
    {
        return $this->morphMany(Link::class, 'linkable');
    }

    public function seo(): MorphOne
    {
        return $this->morphOne(Seo::class, 'seoable');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected static function booted(): void
    {
        static::creating(function (Page $page): void {
            $page->slug = Str::slug($page->title, '_', 'hu');
        });

        static::updating(function (Page $page): void {
            if ($page->isDirty('title')) {
                $page->slug = Str::slug($page->title, '_', 'hu');
            }
        });

        static::deleting(function (Page $page): void {
            $page->images()->get()->each(function (Image $image): void {
                $image->deleteFile();
                $image->delete();
            });

            $page->links()->delete();
            $page->seo()->delete();
        });
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function toSiteMapTag(): Url|string|array
    {
        return Url::create(route('pages.show', $this))
            ->setLastModificationDate($this->updated_at)
            ->setChangeFrequency(Url::CHANGE_FREQUENCY_YEARLY)
            ->setPriority(0.1);
    }
}
