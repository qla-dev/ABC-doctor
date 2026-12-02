<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertOk()->assertSee('ABC Doctor');
    }

    public function test_admin_renders_sign_in_at_the_requested_url(): void
    {
        $this->get('/admin')->assertOk()->assertSee('Sign in');
    }
}
