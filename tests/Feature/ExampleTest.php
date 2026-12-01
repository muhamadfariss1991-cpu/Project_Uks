<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_root_redirects_to_dashboard_without_login(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('dashboard'));
        $this->get('/dashboard')->assertOk();
        $this->get('/login')->assertNotFound();
    }
}
