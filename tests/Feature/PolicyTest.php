<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PolicyTest extends TestCase
{
    #[Test]
    public function test_policy_is_rendered_successfully(): void
    {
        $response = $this->get(route('policy'));

        $response->assertStatus(200);

        $response->assertViewHas('policy');
    }
}
