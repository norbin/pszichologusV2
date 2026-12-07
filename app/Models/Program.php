<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\AsStringable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Spatie\Sitemap\Contracts\Sitemapable;
use Spatie\Sitemap\Tags\Url;

class Program extends Model implements Sitemapable
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'date',
        'location',
        'published',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'datetime',
            'description ' => AsStringable::class,
            'published' => 'boolean',
        ];
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function images(): MorphMany
    {
        return $this->morphMany(Image::class, 'imageable');
    }

    public function seo(): MorphOne
    {
        return $this->morphOne(Seo::class, 'seoable');
    }

    public function subscribers(): HasManyThrough
    {
        return $this->hasManyThrough(User::class, Subscription::class,
            'program_id',
            'id',
            'id',
            'user_id'
        );
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($program) {
            $program->slug = Str::slug($program->title, '_', 'hu');
        });

        static::updating(function ($program) {
            if ($program->isDirty('title')) {
                $program->slug = Str::slug($program->title, '_', 'hu');
            }
        });
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('published', true);
    }

    public function toSitemapTag(): Url|string|array
    {
        return Url::create(route('programs.show', $this))
            ->setLastModificationDate($this->updated_at)
            ->setChangeFrequency(Url::CHANGE_FREQUENCY_YEARLY)
            ->setPriority(0.1);

    }

    public function scopePastProgram(Builder $query): Builder
    {
        return $query->where('date', '<', Carbon::now());
    }

    public function scopeFutureProgram(Builder $query): Builder
    {
        return $query->where('date', '>=', Carbon::now());
    }
}
