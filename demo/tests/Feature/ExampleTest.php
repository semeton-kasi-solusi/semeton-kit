<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_every_component_page_renders(): void
    {
        foreach (collect(config('components'))->collapse() as $slug => [$title]) {
            $this->get("/components/{$slug}")->assertOk()->assertSee($title);
        }

        $this->get('/components/tidak-ada')->assertNotFound();
    }
}
