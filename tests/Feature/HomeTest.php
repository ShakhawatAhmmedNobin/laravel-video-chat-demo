<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\User;

class HomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_redirects_to_login_if_unauthenticated()
    {
        $response = $this->get('/home');
        $response->assertRedirect('/login');
    }

    public function test_home_is_accessible_to_authenticated_user()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/home');

        $response->assertStatus(200);
        $response->assertViewIs('home');
    }
}
