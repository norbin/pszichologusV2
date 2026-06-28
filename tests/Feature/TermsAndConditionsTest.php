<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class TermsAndConditionsTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function test_terms_is_rendered_successfully(): void
    {
        $response = $this->get(route('terms-and-conditions'));

        $response->assertStatus(200);

        $response->assertViewHas('terms');
    }
}
