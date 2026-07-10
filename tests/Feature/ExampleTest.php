<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_root_redirects_to_login(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/login');
    }

    public function test_user_can_login_with_username_and_reach_admin_home(): void
    {
        User::factory()->create([
            'name' => 'Admin Test',
            'username' => 'admin-test',
            'password' => 'secret123',
        ]);

        $response = $this->post('/login', [
            'username' => 'admin-test',
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('admin.home'));
        $this->assertAuthenticated();
        $this->get('/admin')->assertOk()->assertSee('Selamat Datang');
    }

    public function test_dashboard_page_can_be_opened_in_new_tab_route(): void
    {
        $user = User::factory()->create([
            'name' => 'Admin Test',
            'username' => 'admin-test',
            'password' => 'secret123',
        ]);

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('GREEN TOP PROPERTY - OWNER DASHBOARD');
    }
}
