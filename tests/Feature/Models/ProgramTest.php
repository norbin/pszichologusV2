<?php

namespace Tests\Feature\Models;

use App\Models\Program;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ProgramTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function past_and_future_scopes_filter_by_the_program_date(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-07-10 12:00:00'));

        try {
            $pastEvent = Program::factory()->create([
                'title' => 'Past program',
                'date' => now()->subDay(),
            ]);
            $futureEvent = Program::factory()->create([
                'title' => 'Future program',
                'date' => now()->addDay(),
            ]);
            $todayEvent = Program::factory()->create([
                'title' => 'Today program',
                'date' => now(),
            ]);

            $pastPrograms = Program::query()->pastProgram()->get();
            $futurePrograms = Program::query()->futureProgram()->get();

            $this->assertTrue($pastPrograms->contains($pastEvent));
            $this->assertFalse($pastPrograms->contains($futureEvent));
            $this->assertFalse($pastPrograms->contains($todayEvent));

            $this->assertTrue($futurePrograms->contains($futureEvent));
            $this->assertTrue($futurePrograms->contains($todayEvent));
            $this->assertFalse($futurePrograms->contains($pastEvent));
        } finally {
            Carbon::setTestNow();
        }
    }
}
