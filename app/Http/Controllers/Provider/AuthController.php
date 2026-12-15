<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use App\Models\Provider;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class AuthController extends Controller
{
    public function showRegister(): View
    {
        return view('provider.register');
    }

    public function register(Request $request): RedirectResponse
    {
        // Honeypot: real visitors never see or fill this field.
        if ($request->filled('website')) {
            return redirect()->route('provider.login');
        }

        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
            'whatsapp' => preg_replace('/[\s\-()]/', '', (string) $request->input('whatsapp')),
        ]);

        $data = $request->validate(ProfileController::identityRules() + [
            'email' => ['required', 'email', 'max:254', Rule::unique('providers', 'email')],
            'password' => ['required', 'string', 'min:10', 'confirmed'],
        ], ProfileController::MESSAGES);

        $provider = Provider::create($data);
        Auth::guard('provider')->login($provider);
        $request->session()->regenerate();

        return redirect()->route('provider.verification.notice')->with('status', $this->sendVerification($provider));
    }

    public function showLogin(): View
    {
        return view('provider.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::guard('provider')->attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'These details do not match our records.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('provider.dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('provider')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('provider.login');
    }

    public function notice(Request $request): View|RedirectResponse
    {
        return $request->user()->hasVerifiedEmail()
            ? redirect()->route('provider.dashboard')
            : view('provider.verify-email');
    }

    public function verify(Request $request, string $id, string $hash): RedirectResponse
    {
        $provider = $request->user();
        abort_unless(
            hash_equals((string) $provider->getKey(), $id) && hash_equals(sha1($provider->getEmailForVerification()), $hash),
            403
        );

        if (! $provider->hasVerifiedEmail() && $provider->markEmailAsVerified()) {
            event(new Verified($provider));
        }

        return redirect()->route('provider.dashboard')->with('status', 'Email confirmed.');
    }

    public function resend(Request $request): RedirectResponse
    {
        return back()->with('status', $this->sendVerification($request->user()));
    }

    public function showForgot(): View
    {
        return view('provider.forgot-password');
    }

    public function sendReset(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email']]);

        try {
            Password::broker('providers')->sendResetLink(['email' => strtolower((string) $request->input('email'))]);
        } catch (Throwable $e) {
            report($e);
        }

        // Same answer whether or not the account exists.
        return back()->with('status', 'If that email has an account, a reset link is on its way.');
    }

    public function showReset(Request $request, string $token): View
    {
        return view('provider.reset-password', ['token' => $token, 'email' => (string) $request->query('email', '')]);
    }

    public function reset(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:10', 'confirmed'],
        ]);

        $status = Password::broker('providers')->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (Provider $provider, string $password) {
                $provider->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
                event(new PasswordReset($provider));
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            return back()->withErrors(['email' => 'This link is no longer valid. Ask for a new one.'])->onlyInput('email');
        }

        return redirect()->route('provider.login')->with('status', 'Password changed. You can log in.');
    }

    private function sendVerification(Provider $provider): string
    {
        try {
            $provider->sendEmailVerificationNotification();
        } catch (Throwable $e) {
            report($e);

            return 'We could not send the email just now. Press "Send again" in a few minutes.';
        }

        return 'We sent a confirmation link to '.$provider->email.'.';
    }
}
