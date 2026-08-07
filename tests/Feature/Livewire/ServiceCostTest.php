<?php

namespace Tests\Feature\Livewire;

use App\Livewire\Contact\Contact;
use App\Models\ServiceCost;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ServiceCostTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function renders_successfuly()
    {
        $servicescosts = ServiceCost::factory()->count(3)->create();
        $test = Livewire::test(Contact::class);
        foreach ($servicescosts as $servicecost) {
            $test->assertSee($servicecost->name)
                ->assertSee($servicecost->formatted_price);
        }

        $test->assertStatus(200);
    }
}
