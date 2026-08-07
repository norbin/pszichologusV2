<?php

namespace Database\Seeders;

use App\Models\Image;
use App\Models\Program;
use App\Models\Seo;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProgramSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::query()->first() ?? User::factory()->create();

        Program::factory()
            ->count(2)
            ->create()
            ->each(function (Program $program) use ($user): void {
                Image::factory()->forImageable($program)->create();
                Seo::factory()->forSeoable($program)->create();
                Subscription::factory()->forProgram($program)->forUser($user)->create();
            });
    }
}
