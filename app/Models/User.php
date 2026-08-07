<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

/**
 * @property-read string $profile_photo_url
 */
class User extends Authenticatable implements FilamentUser, MustVerifyEmail
{
    use HasFactory;
    use HasRoles;
    use Notifiable;
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'profile_photo_path',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var list<string>
     */
    protected $appends = [
        'profile_photo_url',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the URL to the user's profile photo.
     */
    protected function profilePhotoUrl(): Attribute
    {
        return filter_var($this->profile_photo_path, FILTER_VALIDATE_URL)
            ? Attribute::get(fn () => $this->profile_photo_path)
            : Attribute::get(fn () => 'https://ui-avatars.com/api/?name='.urlencode($this->name).'&color=7F9CF5&background=EBF4FF');
    }

    public function pages(): HasMany
    {
        return $this->hasMany(Page::class);
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function programs(): HasMany
    {
        return $this->hasMany(Program::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function subscribeProgram(Program $program): bool
    {
        // Check if the user is already subscribed
        if ($this->subscriptions()->where('program_id', $program->id)->exists()) {
            return false; // Already subscribed
        }

        // Create a new subscription
        $this->subscriptions()->create([
            'user_id' => $this->id,
            'program_id' => $program->id,
        ]);

        return true;
    }

    public function unsubscribeProgram(Program $program): bool
    {
        $subscription = $this->subscriptions()->where('program_id', $program->id)->first();

        if ($subscription) {
            $subscription->delete();

            return true;
        }

        return false;
    }

    public function subscribed()
    {
        return $this->subscriptions->map(function ($subscription) {
            /** @var Subscription $subscription */
            return $subscription->program;
        });
    }

    public function primaryRole(): ?Role
    {
        /** @var ?Role $role */
        $role = $this->roles()->first();

        return $role;
    }

    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return match ($panel->getId()) {
            'admin' => $this->isAdmin(),
            'account' => true,
            default => false,
        };
    }

    public function scopeAdmins($query): Builder
    {
        return $query->whereHas('roles', function (Builder $query): Builder {
            return $query->where('name', 'admin');
        });
    }

    public function isEditor(): bool
    {
        return $this->hasRole('admin');
    }

    public function isUser(): bool
    {
        return $this->hasAnyRole(['admin', 'user']);
    }
}
