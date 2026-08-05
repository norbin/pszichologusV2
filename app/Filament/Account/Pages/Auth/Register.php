<?php

namespace App\Filament\Account\Pages\Auth;

use App\Models\Role;
use App\Models\User;
use Filament\Auth\Pages\Register as BaseRegister;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use SensitiveParameter;

class Register extends BaseRegister
{
    /** @param array<string, mixed> $data */
    protected function handleRegistration(#[SensitiveParameter] array $data): Model
    {
        Log::info('Account Filament registration handler started.', [
            'email' => $data['email'] ?? null,
        ]);

        $user = parent::handleRegistration($data);

        if ($user instanceof User) {
            $role = Role::query()->firstOrCreate([
                'name' => 'user',
                'guard_name' => 'web',
            ]);

            $user->assignRole($role);

            Log::info('Account Filament registration handler completed.', [
                'user_id' => $user->id,
                'user_email' => $user->email,
            ]);
        }

        return $user;
    }
}
