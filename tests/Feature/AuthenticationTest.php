<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function user_can_log_in_and_open_dashboard(): void
    {
        $user = User::query()->create(['name' => 'Admin Test', 'email' => 'admin@test.local', 'password' => 'password123']);
        $response = $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password123']);
        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->get(route('dashboard'))->assertOk()->assertSee('Dashboard');
    }

    #[Test]
    public function guest_is_redirected_to_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }
}
