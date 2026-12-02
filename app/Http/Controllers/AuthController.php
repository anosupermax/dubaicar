<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin() { return view('auth.login'); }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);
        $user = User::where('email', $data['email'])->first();
        if (! $user || ! $user->is_active) {
            return back()->withErrors(['email' => 'Account not found or deactivated. Contact the Owner.'])->withInput();
        }
        if (! Auth::attempt(['email' => $data['email'], 'password' => $data['password']], $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'The email or password you entered is incorrect.'])->withInput();
        }
        $request->session()->regenerate();
        return redirect()->intended(route('dashboard'));
    }

    public function showAdminLogin()
    {
        if (auth()->check() && auth()->user()->role === 'owner') {
            return redirect()->route('admin.dashboard');
        }
        return view('auth.admin-login');
    }

    public function adminLogin(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);
        $user = User::where('role', 'owner')
            ->where(function ($query) use ($data) {
                $query->where('username', $data['username'])
                    ->orWhere('email', $data['username']);
            })
            ->first();
        if (! $user || ! $user->is_active || $user->role !== 'owner') {
            return back()->withErrors(['username' => 'Invalid administrator credentials.'])->withInput();
        }
        $credentials = $user->username === $data['username']
            ? ['username' => $data['username'], 'password' => $data['password']]
            : ['email' => $user->email, 'password' => $data['password']];
        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['username' => 'The username or password you entered is incorrect.'])->withInput();
        }
        $request->session()->regenerate();
        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request)
    {
        $wasAdmin = $request->user()?->role === 'owner';
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route($wasAdmin ? 'admin.login' : 'login');
    }
}
