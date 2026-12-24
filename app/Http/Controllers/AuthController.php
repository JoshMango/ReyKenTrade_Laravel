<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\Basket;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate(['username' => 'required|string|max:255', 'password' => 'required|string']);
        if (! Auth::attempt($credentials)) {
            return back()->withErrors(['login' => 'Incorrect username or password.'])->onlyInput('username');
        }

        return $this->signedIn($request);
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'fullname' => 'required|string|max:150',
            'username' => 'required|string|alpha_dash:ascii|min:3|max:60|unique:userdata,username',
            'email' => 'required|email|max:255|unique:userdata,email',
            'password' => 'required|string|min:8|max:72|confirmed',
        ]);
        Auth::login(User::create($data));

        return $this->signedIn($request);
    }

    private function signedIn(Request $request)
    {
        $request->session()->regenerate();
        if ($request->user()->isSeller()) {
            $request->session()->forget(['basket', 'url.intended']);

            return to_route('seller.landing');
        }
        app(Basket::class)->merge();
        if ($request->session()->has('notice')) {
            return to_route('cart.index');
        }

        return redirect()->intended(route('home'));
    }

    public function email(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        if (app()->isProduction() && in_array(config('mail.default'), ['log', 'array'], true)) {
            return back()->withErrors(['email' => 'Password reset email is temporarily unavailable.']);
        }
        Password::sendResetLink($request->only('email'));

        return back()->with('success', 'If that email is registered, a reset link will be sent.');
    }

    public function reset(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email', 'token' => 'required|string',
            'password' => 'required|string|min:8|max:72|confirmed',
            'password_confirmation' => 'required|string',
        ]);
        $status = Password::reset($credentials, function (User $user, string $password) {
            $user->update(['password' => $password]);
            if (config('session.driver') === 'database') {
                \Illuminate\Support\Facades\DB::table('sessions')->where('user_id', $user->getKey())->delete();
            }
            event(new PasswordReset($user));
        });

        return $status === Password::PasswordReset
            ? to_route('login')->with('success', 'Your password has been updated. Sign in to continue.')
            : back()->withErrors(['email' => __($status)]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('home');
    }
}
