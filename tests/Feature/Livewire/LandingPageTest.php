<?php

namespace Tests\Feature\Livewire;

use App\Livewire\LandingPage;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    #[Test]
    public function renders_successfully()
    {
        Livewire::test(LandingPage::class)
            ->assertStatus(200);

        Livewire::test(LandingPage::class)
            ->assertSee(['articles', 'reviews', 'contact']);
    }
}
