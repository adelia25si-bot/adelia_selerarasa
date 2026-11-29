<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Password;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use App\Mail\RegistrationResetPasswordMail;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::user()->role === 'admin') {
                return redirect('/dashboard');
            }

            return redirect('/guest');
        }

        return back()->with('error', 'Email atau password salah!');
    }

    public function register(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:8|confirmed',
    ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => $request->password,
        'role' => 'customer',
    ]);

    $token = Password::createToken($user);

    $resetUrl = route('password.reset', [
        'token' => $token,
        'email' => $user->email,
    ]);

    Mail::to($user->email)->send(
        new RegistrationResetPasswordMail(
            $resetUrl,
            $user->name
        )
    );

    return redirect('/auth')->with(
        'success',
        'Registrasi berhasil! Silakan cek email untuk mengatur password.'
    );
}

    public function forgotPassword()
    {
        return view('forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', __($status))
            : back()->withErrors(['email' => __($status)]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only(
                'email',
                'password',
                'password_confirmation',
                'token'
            ),
            function ($user, $password) {
                $user->forceFill([
                    'password' => $password,
                ])->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect('/auth')->with('success', 'Password berhasil diubah! Silakan login.')
            : back()->withErrors(['email' => __($status)]);
    }

    // GOOGLE LOGIN
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            $email = $googleUser->getEmail();

            if (!$email) {
                return redirect('/auth')->with(
                    'error',
                    'Email Google tidak ditemukan.'
                );
            }

            $user = User::where('email', $email)->first();

            if ($user && $user->role !== 'customer') {
                return redirect('/auth')->with(
                    'error',
                    'Akun ini tidak dapat login melalui Google.'
                );
            }

            if (!$user) {
                $user = User::create([
                    'name' => $googleUser->getName() ?? 'Customer',
                    'email' => $email,
                    'password' => Str::random(40),
                    'role' => 'customer',
                ]);
            }

            Auth::login($user);
            $request->session()->regenerate();

            return redirect('/guest');

        } catch (\Throwable $e) {
    Log::error('Google Login Error', [
        'exception' => get_class($e),
        'message' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine(),
    ]);

    return redirect('/auth')->with(
        'error',
        'Login dengan Google gagal. Silakan coba lagi.'
    );
}
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/auth');
    }
}
