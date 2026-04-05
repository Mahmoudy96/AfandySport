<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Tests\TestCase;

/**
 * Google OAuth is mocked here via Socialite::fake() — no network calls and no Google credentials.
 *
 * When this runs: PHPUnit / `php artisan test` (APP_ENV=testing from phpunit.xml).
 *
 * When Google is real: any non-test run (local `php artisan serve`, production) where you do NOT
 * call Socialite::fake() — the app uses GOOGLE_* env vars and the real OAuth redirect/callback.
 */
class GoogleAuthTest extends TestCase
{
    use RefreshDatabase;

    private function makeSocialiteUser(array $overrides = []): SocialiteUser
    {
        $user = new SocialiteUser;
        $user->map(array_merge([
            'id' => 'google-test-id-001',
            'name' => 'Test OAuth User',
            'email' => 'oauth-test@example.com',
        ], $overrides));

        return $user;
    }

    public function test_google_redirect_does_not_call_google_network(): void
    {
        Socialite::fake('google');

        $response = $this->get(route('auth.google'));

        $response->assertRedirect('https://socialite.fake/google/authorize');
    }

    public function test_google_callback_creates_user_and_logs_in(): void
    {
        Socialite::fake('google', $this->makeSocialiteUser([
            'id' => 'new-google-sub',
            'email' => 'newuser@example.com',
            'name' => 'New User',
        ]));

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect(route('store.index'));
        $this->assertAuthenticated();

        $this->assertDatabaseHas('users', [
            'email' => 'newuser@example.com',
            'google_id' => 'new-google-sub',
        ]);
    }

    public function test_google_callback_links_existing_user_by_email(): void
    {
        $existing = User::factory()->create([
            'email' => 'existing@example.com',
            'google_id' => null,
        ]);

        Socialite::fake('google', $this->makeSocialiteUser([
            'id' => 'google-now-linked',
            'email' => 'existing@example.com',
            'name' => 'Updated Name',
        ]));

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect(route('store.index'));
        $this->assertAuthenticatedAs($existing);

        $existing->refresh();
        $this->assertSame('google-now-linked', $existing->google_id);
        $this->assertSame('Updated Name', $existing->name);
    }

    public function test_google_callback_redirects_with_error_when_email_missing(): void
    {
        $user = $this->makeSocialiteUser(['email' => '']);
        $user->email = '';

        Socialite::fake('google', $user);

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect(route('store.index'));
        $response->assertSessionHas('error');
        $this->assertGuest();
    }
}
