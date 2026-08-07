<?php

namespace Tests\Feature\Service;

use App\Models\Page;
use App\Models\Program;
use App\Models\Seo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class SeoServiceTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function test_retrieve_seo_data()
    {
        $page = Page::factory()->create();
        $seo = Seo::factory()->forSeoable($page)->create();

        $data = \App\Facades\Seo::getSeoData($page, $seo);

        $this->assertEquals(e($seo->description), $data['description']);
        $this->assertEquals(e($seo->keywords), $data['keywords']);
        $this->assertEquals(e($page->title), $data['og']['title']);
        $this->assertTrue(filter_var($data['canonical'], FILTER_VALIDATE_URL) !== false);
    }

    #[Test]
    public function test_retrieve_seo_data_for_event_without_seo_record()
    {
        $program = Program::factory()->create([
            'description' => '<p>Program description</p>',
        ]);

        $data = \App\Facades\Seo::getSeoData($program);

        $this->assertEquals(e('Program description'), $data['description']);
        $this->assertEquals(e(config('seo.keywords')), $data['keywords']);
        $this->assertEquals(e(config('seo.author')), $data['author']);
        $this->assertEquals(e(config('seo.robots')), $data['robots']);
        $this->assertEquals(e($program->title), $data['og']['title']);
        $this->assertEquals(e('Program description'), $data['og']['description']);
        $this->assertTrue(filter_var($data['canonical'], FILTER_VALIDATE_URL) !== false);
    }
}
