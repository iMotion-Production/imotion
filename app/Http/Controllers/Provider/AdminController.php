<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use App\Models\Provider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function showLogin(): View
    {
        return view('provider.admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // is_admin is part of the query: a mailbox client's correct password is refused here.
        if (! Auth::guard('web')->attempt($credentials + ['is_admin' => true])) {
            return back()->withErrors(['email' => 'These details do not match an admin account.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->route('provider.admin.index');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('provider.admin.login');
    }

    public function index(): View
    {
        return view('provider.admin.index', [
            'providers' => Provider::orderByRaw("case status when 'pending' then 0 when 'approved' then 1 else 2 end")
                ->latest()->paginate(25),
            'waiting' => Provider::where('status', Provider::PENDING)->count(),
        ]);
    }

    public function approve(Provider $provider): RedirectResponse
    {
        if (! $provider->hasVerifiedEmail()) {
            return back()->with('status', $provider->business_name.' has not confirmed their email yet.');
        }

        $provider->forceFill(['status' => Provider::APPROVED, 'approved_at' => now(), 'review_note' => null])->save();

        return back()->with('status', $provider->business_name.' approved.');
    }

    public function suspend(Request $request, Provider $provider): RedirectResponse
    {
        $data = $request->validate(['review_note' => ['nullable', 'string', 'max:300']]);

        $provider->forceFill([
            'status' => Provider::SUSPENDED, 'approved_at' => null, 'review_note' => $data['review_note'] ?? null,
        ])->save();

        return back()->with('status', $provider->business_name.' suspended.');
    }
}
