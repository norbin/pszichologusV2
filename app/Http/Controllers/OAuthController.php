<?php

namespace App\Http\Controllers;

use App\Models\ConnectedAccount;
use App\Models\Role;
use App\Models\User;
use App\Service\OAuthProviderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Laravel\Socialite\Contracts\User as ProviderUser;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\One\User as OAuth1User;
use Laravel\Socialite\Two\User as OAuth2User;

class OAuthController extends Controller
{
    public function __construct(private readonly OAuthProviderService $providers) {}

    public function redirect(string $provider): RedirectResponse
    {
        abort_unless($this->providers->isEnabled($provider), 404);

        return Socialite::driver($provider)->redirect();
    }

    public function callback(string $provider): RedirectResponse
    {
        abort_unless($this->providers->isEnabled($provider), 404);

        $providerUser = Socialite::driver($provider)->user();

        $user = DB::transaction(function () use ($provider, $providerUser): User {
            $connectedAccount = ConnectedAccount::query()
                ->where('provider', $provider)
                ->where('provider_id', $providerUser->getId())
                ->first();

            if ($connectedAccount instanceof ConnectedAccount) {
                $this->updateConnectedAccount($connectedAccount, $providerUser);

                return $connectedAccount->user;
            }

            $user = Auth::user() ?? $this->findOrCreateUser($providerUser);

            $this->createConnectedAccount($user, $provider, $providerUser);

            return $user;
        });

        Auth::login($user, remember: true);

        return redirect()->intended(route('dashboard', absolute: false));
    }

    private function findOrCreateUser(ProviderUser $providerUser): User
    {
        $email = $providerUser->getEmail() ?? $this->generatedEmail($providerUser);

        $user = User::query()->where('email', $email)->first();

        if ($user instanceof User) {
            if (blank($user->profile_photo_path) && filled($providerUser->getAvatar())) {
                $user->forceFill(['profile_photo_path' => $providerUser->getAvatar()])->save();
            }

            return $user;
        }

        $role = Role::query()->where('name', 'user')->firstOrFail();

        $user = User::query()->create([
            'name' => $providerUser->getName() ?? $providerUser->getNickname() ?? $email,
            'email' => $email,
            'role_id' => $role->id,
            'profile_photo_path' => $providerUser->getAvatar(),
        ]);

        $user->markEmailAsVerified();

        return $user;
    }

    private function createConnectedAccount(User $user, string $provider, ProviderUser $providerUser): ConnectedAccount
    {
        return $user->connectedAccounts()->create($this->connectedAccountAttributes($provider, $providerUser));
    }

    private function updateConnectedAccount(ConnectedAccount $connectedAccount, ProviderUser $providerUser): void
    {
        $connectedAccount->forceFill($this->connectedAccountAttributes($connectedAccount->provider, $providerUser))->save();
    }

    /**
     * @return array<string, mixed>
     */
    private function connectedAccountAttributes(string $provider, ProviderUser $providerUser): array
    {
        return [
            'provider' => $provider,
            'provider_id' => $providerUser->getId(),
            'name' => $providerUser->getName(),
            'nickname' => $providerUser->getNickname(),
            'email' => $providerUser->getEmail(),
            'avatar_path' => $providerUser->getAvatar(),
            'token' => $this->token($providerUser),
            'secret' => $this->tokenSecret($providerUser),
            'refresh_token' => $this->refreshToken($providerUser),
            'expires_at' => $this->expiresAt($providerUser),
        ];
    }

    private function token(ProviderUser $providerUser): string
    {
        if ($providerUser instanceof OAuth1User || $providerUser instanceof OAuth2User) {
            return $providerUser->token;
        }

        return Str::random(80);
    }

    private function tokenSecret(ProviderUser $providerUser): ?string
    {
        return $providerUser instanceof OAuth1User ? $providerUser->tokenSecret : null;
    }

    private function refreshToken(ProviderUser $providerUser): ?string
    {
        return $providerUser instanceof OAuth2User ? $providerUser->refreshToken : null;
    }

    private function expiresAt(ProviderUser $providerUser): mixed
    {
        return $providerUser instanceof OAuth2User ? now()->addSeconds($providerUser->expiresIn) : null;
    }

    private function generatedEmail(ProviderUser $providerUser): string
    {
        return "{$providerUser->getId()}@oauth.".parse_url(config('app.url'), PHP_URL_HOST);
    }
}
