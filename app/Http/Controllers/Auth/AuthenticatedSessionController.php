<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }
    private function redirectByRole(): string
    {
        $role = auth()->user()?->role;

        return match ($role) {
            'merchant' => route('merchant.dashboard'),
            'customer' => route('customer.dashboard'),
            'super_admin' => route('admin.dashboard'),
            default => '/dashboard',
        };
    }
    
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $redirectUrl = $request->input('redirect');
        if ($redirectUrl) {
            return redirect($redirectUrl)->with('success', 'Login berhasil!');
        }

        return redirect()->intended($this->redirectByRole());
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
