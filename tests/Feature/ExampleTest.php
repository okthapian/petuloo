<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_displays_petuloo_sections(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Good coffee.')
            ->assertSee('Pilih yang paling')
            ->assertSee('Selalu jadi')
            ->assertSee('hello@petuloo.com');
    }
}
