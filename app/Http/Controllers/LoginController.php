<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view("login");
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => "required|email",
            'password' => "required"
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/');
        }

        return back()->withErrors(['email' => 'The provided credentials do not match our records.',])->withInput();
    }

    public function googleAuthentication()
    {
        return Socialite::driver('google')->redirect();
    }

    public function googleCallback()
    {
        $user = Socialite::driver('google')->user();

        $credentials  = User::updateOrCreate([
            'google_id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'avatar' => $user->avatar,
        ]);

        Auth::login($credentials);

        return redirect()->route('home');
    }

    public function githubAuthentication()
    {
        return Socialite::driver('github')->redirect();
    }

    public function githubCallback()
    {
        $user = Socialite::driver('github')->user();

        $credentials  = User::updateOrCreate([
            'github_id' => $user->id,
            'name' => $user->name,
            'avatar' => $user->avatar,
        ]);

        Auth::login($credentials);

        return redirect()->route('home');
    }

    public function facebookAuthentication() {
        return Socialite::driver('facebook')->redirect();
    }

    public function facebookCallback() {
        $user = Socialite::driver('github')->user();

        dd($user);
    }




    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route("login");
    }
}
