<?php

namespace Tests\Feature\Service;

use App\Models\Page;
use App\Models\Seo;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
}
