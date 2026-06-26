<?php

namespace App\Service;

use Illuminate\Support\Collection;

class OAuthProviderService
{
    /**
     * @return Collection<int, array{id: string, name: string, buttonLabel: string}>
     */
    public function enabledProviders(): Collection
    {
        return collect(config('oauth.providers', []))
            ->filter(fn (array $provider, string $id): bool => filled(config("services.$id.client_id")) && filled(config("services.$id.client_secret")))
            ->map(fn (array $provider, string $id): array => [
                'id' => $id,
                'name' => $provider['name'] ?? str($id)->headline()->toString(),
                'buttonLabel' => $provider['button_label'] ?? __('Continue with :provider', ['provider' => $provider['name'] ?? str($id)->headline()->toString()]),
            ])
            ->values();
    }

    public function isEnabled(string $provider): bool
    {
        return $this->enabledProviders()->contains('id', $provider);
    }
}
