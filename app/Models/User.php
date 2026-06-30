<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;

/**
 * @property-read string $profile_photo_url
 */
class User extends Authenticatable implements FilamentUser
{
    use HasApiTokens;
    use HasFactory;
    use HasProfilePhoto {
        HasProfilePhoto::profilePhotoUrl as getPhotoUrl;
    }
    use Notifiable;
    use SoftDeletes;
    use TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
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
        ];
    }

    /**
     * Get the URL to the user's profile photo.
     */
    protected function profilePhotoUrl(): Attribute
    {
        return filter_var($this->profile_photo_path, FILTER_VALIDATE_URL)
            ? Attribute::get(fn () => $this->profile_photo_path)
            : $this->getPhotoUrl();
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function pages(): HasMany
    {
        return $this->hasMany(Page::class);
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }

    public function connectedAccounts(): HasMany
    {
        return $this->hasMany(ConnectedAccount::class);
    }

    public function ownsConnectedAccount(ConnectedAccount $connectedAccount): bool
    {
        return $this->id === $connectedAccount->user_id;
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function subscribeEvent(Event $event): bool
    {
        // Check if the user is already subscribed
        if ($this->subscriptions()->where('event_id', $event->id)->exists()) {
            return false; // Already subscribed
        }

        // Create a new subscription
        $this->subscriptions()->create([
            'user_id' => $this->id,
            'event_id' => $event->id,
        ]);

        return true;
    }

    public function unSubscribeEvent(Event $event): bool
    {
        $subscription = $this->subscriptions()->where('event_id', $event->id)->first();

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
            return $subscription->event;
        });
    }

    public function assignRole(Role $role): self
    {
        $this->role()->associate($role);
        $this->save();

        return $this;
    }

    public function isAdmin(): bool
    {
        return $this->role()->where('name', 'admin')->exists();
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $panel->getId() === 'admin' && $this->isAdmin();
    }

    public function scopeAdmins($query): Builder
    {
        return $query->whereHas('role', function (Builder $query) {
            return $query->where('name', 'admin');
        });
    }

    public function isEditor(): bool
    {
        return $this->role()->whereIn('name', ['admin', 'editor'])->exists();
    }

    public function isUser(): bool
    {
        return $this->role()->whereIn('name', ['admin', 'editor', 'user'])->exists();
    }
}
