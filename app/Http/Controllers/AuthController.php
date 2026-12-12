<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin() { return view('auth.login'); }

    public function login(Request $r)
    {
        $cred = $r->validate(['email' => 'required|email', 'password' => 'required']);
        if (! Auth::attempt($cred, $r->boolean('remember'))) {
            return back()->withErrors(['email' => __('Λάθος email ή κωδικός.')])->onlyInput('email');
        }
        $r->session()->regenerate();

        return redirect()->intended('/admin');
    }

    public function showRegister() { return view('auth.register'); }

    public function register(Request $r)
    {
        $data = $r->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:190|unique:users',
            'password' => ['required', 'confirmed', Password::min(10)],
            'privacy' => 'accepted',
        ]);
        $user = User::create([
            'name' => $data['name'], 'email' => $data['email'], 'password' => $data['password'],
            'role' => 'researcher', 'locale' => app()->getLocale(), 'privacy_accepted_at' => now(),
        ]);
        event(new \Illuminate\Auth\Events\Registered($user));
        Auth::login($user);

        return redirect()->route('verification.notice');
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();

        return redirect('/');
    }

    /** GDPR: διαγραφή λογαριασμού. Τα υλικά παραμένουν στο έργο αλλά αποσυνδέονται από τον λογαριασμό μόνο μέσω διαχειριστή. */
    public function exportData(Request $r)
    {
        $u = $r->user();

        return response()->json([
            'user' => $u->only(['name', 'email', 'role', 'created_at', 'privacy_accepted_at']),
            'records' => $u->records()->withTrashed()->get(['uuid', 'type', 'title', 'status', 'created_at']),
        ])->header('Content-Disposition', 'attachment; filename="my-data.json"');
    }
}
