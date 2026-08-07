<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\Programs\Pages\CreateProgram;
use App\Filament\Resources\Programs\Pages\EditProgram;
use App\Filament\Resources\Programs\Pages\ListPrograms;
use App\Filament\Resources\Programs\ProgramResource;
use App\Filament\Resources\Programs\RelationManagers\ImagesRelationManager;
use App\Models\Image;
use App\Models\Program;
use App\Models\Role;
use App\Models\User;
use Filament\Actions\CreateAction as FilamentCreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ProgramResourceTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create();
        $this->admin->assignRole(Role::factory()->admin()->create());

        $this->actingAs($this->admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_program_resource_list_renders_records(): void
    {
        $programs = Program::factory()->for($this->admin)->count(3)->create();

        Livewire::test(ListPrograms::class)
            ->assertOk()
            ->assertCanSeeTableRecords($programs);
    }

    public function test_program_resource_lists_subscriber_count_and_modal_users(): void
    {
        $program = Program::factory()->for($this->admin)->create();
        $subscribers = User::factory()->count(2)->create();

        $subscribers->each->subscribeProgram($program);

        Livewire::test(ListPrograms::class)
            ->assertTableColumnExists('subscribers_count')
            ->assertTableColumnStateSet('subscribers_count', 2, $program)
            ->mountAction(TestAction::make('viewSubscribers')->table($program))
            ->assertMountedActionModalSee($subscribers[0]->name)
            ->assertMountedActionModalSee($subscribers[0]->email)
            ->assertMountedActionModalSee($subscribers[1]->name)
            ->assertMountedActionModalSee($subscribers[1]->email);
    }

    public function test_program_table_can_publish_and_unpublish_program(): void
    {
        $program = Program::factory()->for($this->admin)->create(['published' => false]);

        Livewire::test(ListPrograms::class)
            ->assertActionExists(TestAction::make(EditAction::class)->table($program))
            ->assertActionExists(TestAction::make(DeleteAction::class)->table($program))
            ->assertActionVisible(TestAction::make('publish')->table($program))
            ->assertActionHidden(TestAction::make('unpublish')->table($program))
            ->callAction(TestAction::make('publish')->table($program));

        $this->assertTrue($program->refresh()->published);

        Livewire::test(ListPrograms::class)
            ->assertActionHidden(TestAction::make('publish')->table($program))
            ->assertActionVisible(TestAction::make('unpublish')->table($program))
            ->callAction(TestAction::make('unpublish')->table($program));

        $this->assertFalse($program->refresh()->published);
    }

    public function test_program_resource_creates_program_with_image_and_seo(): void
    {
        Storage::fake(Image::DISK);
        $upload = UploadedFile::fake()->image('program.png');
        $date = now()->addDay()->startOfMinute();

        Livewire::test(CreateProgram::class)
            ->fillForm([
                'user_id' => $this->admin->id,
                'title' => 'Filament managed program',
                'description' => '<p>Program description managed through Filament.</p>',
                'date' => $date->toDateTimeString(),
                'location' => 'Budapest',
                'published' => true,
                'images' => [
                    ['name' => [$upload]],
                ],
                'seo' => [
                    'title' => 'Program SEO title',
                    'description' => 'Program SEO description',
                    'author' => $this->admin->name,
                ],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $program = Program::query()->where('title', 'Filament managed program')->firstOrFail();
        $image = $program->images()->sole();

        $this->assertTrue($program->user->is($this->admin));
        $this->assertSame('filament_managed_program', $program->slug);
        $this->assertTrue($program->date->equalTo($date));
        $this->assertTrue($program->published);
        $this->assertSame('Program SEO title', $program->seo?->title);
        $this->assertSame('pages-images/', $image->path);
        Storage::disk(Image::DISK)->assertExists($image->full_path);
    }

    public function test_program_resource_validates_required_fields(): void
    {
        Livewire::test(CreateProgram::class)
            ->fillForm([
                'user_id' => null,
                'title' => 'bad',
                'description' => null,
                'date' => null,
            ])
            ->call('create')
            ->assertHasFormErrors([
                'user_id' => 'required',
                'title' => 'min',
                'date' => 'required',
            ]);
    }

    public function test_program_resource_registers_image_relation_manager(): void
    {
        $program = Program::factory()->for($this->admin)->create();

        Livewire::test(EditProgram::class, ['record' => $program->getRouteKey()])
            ->assertOk()
            ->assertSeeLivewire(ImagesRelationManager::class);

        $this->assertSame([
            ImagesRelationManager::class,
        ], ProgramResource::getRelations());
    }

    public function test_program_image_relation_manager_creates_image_with_path(): void
    {
        Storage::fake(Image::DISK);
        $program = Program::factory()->for($this->admin)->create();
        $upload = UploadedFile::fake()->image('program.png');

        Livewire::test(ImagesRelationManager::class, [
            'ownerRecord' => $program,
            'pageClass' => EditProgram::class,
        ])
            ->callAction(TestAction::make(FilamentCreateAction::class)->table(), data: [
                'name' => [$upload],
            ])
            ->assertHasNoFormErrors();

        $image = $program->images()->sole();

        $this->assertSame('pages-images/', $image->path);
        Storage::disk(Image::DISK)->assertExists($image->full_path);
    }
}
