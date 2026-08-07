<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\ServiceCosts\Pages\CreateServiceCost;
use App\Filament\Resources\ServiceCosts\Pages\EditServiceCost;
use App\Filament\Resources\ServiceCosts\Pages\ListServiceCosts;
use App\Models\Role;
use App\Models\ServiceCost;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ServiceCostResourceTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create();
        $role = Role::factory()->admin()->create();
        $this->admin->roles()->attach($role);
        $this->actingAs($this->admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_service_cost_resource_list_renders_records(): void
    {
        $serviceCosts = ServiceCost::factory()->count(3)->create();

        Livewire::test(ListServiceCosts::class)
            ->assertOk()
            ->assertCanSeeTableRecords($serviceCosts);
    }

    public function test_service_cost_resource_creates_service_cost(): void
    {
        Livewire::test(CreateServiceCost::class)
            ->fillForm([
                'name' => 'Egyéni tanácsadás',
                'price' => 21_000,
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertNotified()
            ->assertRedirect();

        $serviceCost = ServiceCost::query()
            ->where('name', 'Egyéni tanácsadás')
            ->firstOrFail();

        $this->assertSame(21_000, $serviceCost->price);
    }

    public function test_service_cost_resource_validates_required_fields(): void
    {
        Livewire::test(CreateServiceCost::class)
            ->fillForm([
                'name' => null,
                'price' => -1,
            ])
            ->call('create')
            ->assertHasFormErrors([
                'name' => 'required',
                'price' => 'min',
            ]);
    }

    public function test_service_cost_resource_updates_service_cost(): void
    {
        $serviceCost = ServiceCost::factory()->create([
            'name' => 'Old service',
            'price' => 10_000,
        ]);

        Livewire::test(EditServiceCost::class, ['record' => $serviceCost->getRouteKey()])
            ->fillForm([
                'name' => 'Updated service',
                'price' => 12_000,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $serviceCost->refresh();

        $this->assertSame('Updated service', $serviceCost->name);
        $this->assertSame(12_000, $serviceCost->price);
    }
}
