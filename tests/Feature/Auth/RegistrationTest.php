<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Notifications\NewBuyerRegistrationNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered()
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register()
    {
        Notification::fake();
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertGuest();
        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'role' => 'buyer',
            'is_approved' => false,
        ]);
        $response->assertRedirect(route('login', absolute: false));
        $response->assertSessionHas('status', 'Your account is awaiting admin approval. You will be able to log in once it has been approved.');
        Notification::assertSentTo($admin, NewBuyerRegistrationNotification::class);
    }

    public function test_unapproved_buyers_cannot_log_in_until_an_admin_approves_them()
    {
        $this->withoutVite();

        $buyer = User::factory()->create([
            'role' => 'buyer',
            'is_approved' => false,
            'password' => 'password',
        ]);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->post('/login', [
            'email' => $buyer->email,
            'password' => 'password',
        ])->assertSessionHasErrors(['email' => 'Your account is awaiting admin approval.']);

        $this->assertGuest();

        $this->actingAs($admin)
            ->get(route('buyers.index'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('buyers/index')
                ->where('buyers.data.0.id', $buyer->id)
                ->where('buyers.data.0.is_approved', false));

        $this->patch(route('buyer-approvals.approve', $buyer))
            ->assertRedirect(route('buyers.index'));

        $this->post('/logout');

        $this->post('/login', [
            'email' => $buyer->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard', absolute: false));

        $this->assertAuthenticatedAs($buyer);
    }
}
