<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GoogleAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_shows_sign_in_with_google_button(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Sign in with Google')
            ->assertSee(route('auth.google.redirect'));
    }

    public function test_google_redirect_fails_gracefully_when_not_configured(): void
    {
        config([
            'services.google.client_id' => '',
            'services.google.client_secret' => '',
        ]);

        $this->get('/auth/google')
            ->assertRedirect('/')
            ->assertSessionHas('auth_error');
    }

    public function test_google_redirect_sends_user_to_google_oauth(): void
    {
        config([
            'services.google.client_id' => 'google-client-id',
            'services.google.client_secret' => 'google-client-secret',
            'services.google.redirect' => 'http://localhost/auth/google/callback',
        ]);

        $response = $this->get('/auth/google');

        $response->assertRedirect();
        $location = (string) $response->headers->get('Location');

        $this->assertStringStartsWith('https://accounts.google.com/o/oauth2/v2/auth?', $location);
        $this->assertStringContainsString('client_id=google-client-id', $location);
        $this->assertStringContainsString('redirect_uri='.urlencode('http://localhost/auth/google/callback'), $location);
        $this->assertStringContainsString('scope=openid+email+profile', $location);
        $response->assertSessionHas('google_oauth_state');
    }

    public function test_google_callback_creates_user_and_logs_them_in(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response([
                'access_token' => 'google-access-token',
                'token_type' => 'Bearer',
            ]),
            'https://openidconnect.googleapis.com/v1/userinfo' => Http::response([
                'sub' => 'google-123456',
                'name' => 'Hammad Raza',
                'email' => 'hammad@example.com',
                'picture' => 'https://example.com/avatar.png',
                'email_verified' => true,
            ]),
        ]);

        config([
            'services.google.client_id' => 'google-client-id',
            'services.google.client_secret' => 'google-client-secret',
            'services.google.redirect' => 'http://localhost/auth/google/callback',
        ]);

        $response = $this->withSession(['google_oauth_state' => 'valid-state'])
            ->get('/auth/google/callback?code=auth-code-123&state=valid-state');

        $response->assertRedirect('/')
            ->assertSessionHas('auth_status', 'Signed in as Hammad Raza.');

        $user = User::query()->where('email', 'hammad@example.com')->first();
        $this->assertNotNull($user);
        $this->assertSame('Hammad Raza', $user->name);
        $this->assertSame('google-123456', $user->google_id);
        $this->assertSame('https://example.com/avatar.png', $user->avatar);
        $this->assertAuthenticatedAs($user);

        $this->get('/')
            ->assertOk()
            ->assertSee('Hammad Raza')
            ->assertSee('Sign out');
    }

    public function test_google_callback_rejects_invalid_state(): void
    {
        Http::preventStrayRequests();

        $this->withSession(['google_oauth_state' => 'expected-state'])
            ->get('/auth/google/callback?code=auth-code&state=wrong-state')
            ->assertRedirect('/')
            ->assertSessionHas('auth_error', 'Invalid Google login state. Please try again.');

        $this->assertGuest();
    }

    public function test_logout_signs_out_authenticated_user(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/logout')
            ->assertRedirect('/')
            ->assertSessionHas('auth_status', 'You have been signed out.');

        $this->assertGuest();
    }

    public function test_google_redirect_uses_https_behind_vercel_proxy(): void
    {
        config([
            'services.google.client_id' => 'google-client-id',
            'services.google.client_secret' => 'google-client-secret',
            'services.google.redirect' => '',
        ]);

        $response = $this->withHeaders([
            'Host' => 'chatbox-demo.vercel.app',
            'X-Forwarded-Host' => 'chatbox-demo.vercel.app',
            'X-Forwarded-Proto' => 'https',
        ])->get('http://chatbox-demo.vercel.app/auth/google');

        $response->assertRedirect();
        $location = (string) $response->headers->get('Location');

        $this->assertStringContainsString(
            'redirect_uri='.urlencode('https://chatbox-demo.vercel.app/auth/google/callback'),
            $location
        );
    }

    public function test_google_callback_falls_back_to_session_when_sqlite_database_is_missing(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response([
                'access_token' => 'google-access-token',
                'token_type' => 'Bearer',
            ]),
            'https://openidconnect.googleapis.com/v1/userinfo' => Http::response([
                'sub' => 'google-999',
                'name' => 'Vercel User',
                'email' => 'vercel@example.com',
                'picture' => 'https://example.com/vercel.png',
            ]),
        ]);

        config([
            'services.google.client_id' => 'google-client-id',
            'services.google.client_secret' => 'google-client-secret',
            'services.google.redirect' => 'https://chatbox-demo.vercel.app/auth/google/callback',
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => '/nonexistent/path/database.sqlite',
        ]);

        $response = $this->withSession(['google_oauth_state' => 'valid-state'])
            ->get('/auth/google/callback?code=auth-code-123&state=valid-state');

        $response->assertRedirect('/')
            ->assertSessionHas('auth_status', 'Signed in as Vercel User.')
            ->assertSessionHas('google_user.email', 'vercel@example.com');

        $this->get('/')
            ->assertOk()
            ->assertSee('Vercel User')
            ->assertSee('Sign out');
    }
}
