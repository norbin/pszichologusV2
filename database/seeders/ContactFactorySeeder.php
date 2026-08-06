<?php

namespace Database\Seeders;

use App\Models\Contact;
use Illuminate\Database\Seeder;

class ContactFactorySeeder extends Seeder
{
    public function run(): void
    {
        Contact::factory()->count(2)->create();
    }
}
