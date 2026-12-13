<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Database\SQLiteDatabaseDoesNotExistException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use PDOException;

class GoogleAuthController extends Controller
{
    /**
     * Redirect the user to Google's OAuth 2.0 consent screen.
     */
    public function redirect(Request $request): RedirectResponse
    {
        $clientId = trim((string) config('services.google.client_id'));
        $clientSecret = trim((string) config('services.google.client_secret'));

        if ($clientId === '' || $clientSecret === '') {
            return redirect('/')->with(
                'auth_error',
                'Google login is not configured. Add GOOGLE_CLIENT_ID and GOOGLE_CLIENT_SECRET to your environment.'
            );
        }

        $state = Str::random(40);
        $request->session()->put('google_oauth_state', $state);

        $query = http_build_query([
            'client_id' => $clientId,
            'redirect_uri' => $this->redirectUri(),
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'prompt' => 'select_account',
        ]);

        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?'.$query);
    }

    /**
     * Handle the OAuth 2.0 callback from Google and sign the user in.
     */
    public function callback(Request $request): RedirectResponse
    {
        if ($request->filled('error')) {
            return redirect('/')->with('auth_error', 'Google sign-in was cancelled or denied.');
        }

        $expectedState = (string) $request->session()->pull('google_oauth_state', '');
        $providedState = (string) $request->query('state', '');
        $code = (string) $request->query('code', '');

        if ($expectedState === '' || $code === '' || ! hash_equals($expectedState, $providedState)) {
            return redirect('/')->with('auth_error', 'Invalid Google login state. Please try again.');
        }

        $clientId = trim((string) config('services.google.client_id'));
        $clientSecret = trim((string) config('services.google.client_secret'));

        if ($clientId === '' || $clientSecret === '') {
            return redirect('/')->with('auth_error', 'Google login credentials are missing.');
        }

        $tokenResponse = Http::asForm()
            ->acceptJson()
            ->connectTimeout(5)
            ->timeout(15)
            ->post('https://oauth2.googleapis.com/token', [
                'code' => $code,
                'client_id' => $clientId,
                'client_secret' => $clientSecret,
                'redirect_uri' => $this->redirectUri(),
                'grant_type' => 'authorization_code',
            ]);

        $accessToken = $tokenResponse->json('access_token');

        if (! $tokenResponse->successful() || ! is_string($accessToken) || $accessToken === '') {
            return redirect('/')->with('auth_error', 'Could not verify your Google login. Please try again.');
        }

        $userResponse = Http::withToken($accessToken)
            ->acceptJson()
            ->connectTimeout(5)
            ->timeout(15)
            ->get('https://openidconnect.googleapis.com/v1/userinfo');

        $email = $userResponse->json('email');

        if (! $userResponse->successful() || ! is_string($email) || $email === '') {
            return redirect('/')->with('auth_error', 'Could not retrieve your Google account profile.');
        }

        $name = (string) ($userResponse->json('name') ?: Str::before($email, '@'));
        $googleId = $userResponse->json('sub');
        $avatar = $userResponse->json('picture');

        $profile = [
            'name' => $name,
            'email' => $email,
            'google_id' => is_string($googleId) ? $googleId : null,
            'avatar' => is_string($avatar) ? $avatar : null,
        ];

        $this->authenticateUser($profile);

        $request->session()->regenerate();
        $request->session()->put('google_user', $profile);

        return redirect('/')->with('auth_status', 'Signed in as '.$name.'.');
    }

    /**
     * Sign the authenticated user out of the application.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->forget('google_user');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('auth_status', 'You have been signed out.');
    }

    /**
     * Resolve the Google OAuth callback URL.
     */
    private function redirectUri(): string
    {
        $configured = trim((string) config('services.google.redirect'));

        return $configured !== '' ? $configured : route('auth.google.callback');
    }

    /**
     * Persist and authenticate the user when a database is available.
     *
     * @param  array{name: string, email: string, google_id: ?string, avatar: ?string}  $profile
     */
    private function authenticateUser(array $profile): void
    {
        try {
            $user = User::query()->where('email', $profile['email'])->first();

            if ($user === null) {
                $user = User::query()->create([
                    'name' => $profile['name'],
                    'email' => $profile['email'],
                    'google_id' => $profile['google_id'],
                    'avatar' => $profile['avatar'],
                    'email_verified_at' => now(),
                    'password' => Hash::make(Str::random(32)),
                ]);
            } else {
                $user->forceFill([
                    'name' => $profile['name'],
                    'google_id' => $profile['google_id'] ?? $user->google_id,
                    'avatar' => $profile['avatar'] ?? $user->avatar,
                    'email_verified_at' => $user->email_verified_at ?? now(),
                ])->save();
            }

            Auth::login($user, true);
        } catch (QueryException|PDOException|SQLiteDatabaseDoesNotExistException) {
            // Stateless deployments (e.g. cookie sessions without a database) fall back to session profile.
        }
    }
}
