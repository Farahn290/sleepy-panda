<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\ResetPasswordMail;

class AuthController extends Controller
{
    /**
     * Show login page
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Handle login request
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:8',
        ], [
            'email.required' => 'username/password incorrect',
            'email.email' => 'username/password incorrect',
            'password.required' => 'username/password incorrect',
            'password.min' => 'username/password incorrect',
        ]);

        // Validate domain - reject @ganteng.com
        $email = $request->email;
        $domain = substr(strrchr($email, "@"), 1);
        
        if ($domain === 'ganteng.com') {
            return back()->withErrors(['email' => 'username/password incorrect'])->withInput();
        }

        $user = User::where('email', $email)->first();

        if (!$user || !Hash::check($request->password, $user->hashed_password)) {
            return back()->withErrors(['email' => 'username/password incorrect'])->withInput();
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended('/dashboard');
    }

    /**
     * Show registration page
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Handle registration request
     */
    public function register(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ], [
            'email.required' => 'username/password incorrect',
            'email.email' => 'username/password incorrect',
            'email.unique' => 'username/password incorrect',
            'password.required' => 'username/password incorrect',
            'password.min' => 'username/password incorrect',
            'password.confirmed' => 'username/password incorrect',
        ]);

        // Validate domain - reject @ganteng.com
        $email = $request->email;
        $domain = substr(strrchr($email, "@"), 1);
        
        if ($domain === 'ganteng.com') {
            return back()->withErrors(['email' => 'username/password incorrect'])->withInput();
        }

        $user = User::create([
            'email' => $request->email,
            'hashed_password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        return redirect('/dashboard');
    }

    /**
     * Show forgot password page
     */
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle forgot password request
     */
    public function forgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ], [
            'email.required' => 'email tidak boleh kosong',
            'email.email' => 'Email Anda Salah',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Email Anda Salah'])->withInput();
        }

        // Generate OTP
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $token = Str::random(60);

        $user->update(['reset_token' => $token]);

        // Send email with OTP
        try {
            Mail::to($user->email)->send(new ResetPasswordMail($otp, $token));
            return redirect()->route('reset.password.form', ['token' => $token])
                ->with('success', 'OTP telah dikirim ke email Anda');
        } catch (\Exception $e) {
            return back()->withErrors(['email' => 'Gagal mengirim email. Silakan coba lagi.'])->withInput();
        }
    }

    /**
     * Show reset password form
     */
    public function showResetPassword($token)
    {
        return view('auth.reset-password', ['token' => $token]);
    }

    /**
     * Handle reset password
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::where('reset_token', $request->token)->first();

        if (!$user) {
            return back()->withErrors(['token' => 'Token tidak valid']);
        }

        $user->update([
            'hashed_password' => Hash::make($request->password),
            'reset_token' => null,
        ]);

        return redirect()->route('login')->with('success', 'Password berhasil direset. Silakan login.');
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
