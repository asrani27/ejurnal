<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRegisterRequest;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    /**
     * Handle an incoming authentication attempt.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Update last login timestamp
            Auth::user()->update(['last_login_at' => now()]);

            // Redirect based on user role
            $user = Auth::user();
            
            return match($user->role) {
                'Admin' => redirect()->intended(route('admin.dashboard')),
                'Author' => redirect()->intended(route('author.dashboard')),
                'Editor' => redirect()->intended(route('editor.dashboard')),
                default => redirect()->intended(route('admin.dashboard')),
            };
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    /**
     * Handle user registration.
     */
    public function register(StoreRegisterRequest $request): RedirectResponse
    {
        try {
            DB::beginTransaction();

            // Create user with Author role (registered users are always Authors)
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => $request->password,
                'role' => 'Author',
                'is_active' => true,
                'email_verified_at' => now(),
            ]);

            // Create user profile with academic role
            UserProfile::create([
                'user_id' => $user->id,
                'academic_role' => $request->academic_role,
                'notification_email' => true,
                'notification_push' => true,
                'notification_weekly' => false,
            ]);

            DB::commit();

            // Log the registration
            Log::info('New user registered', [
                'user_id' => $user->id,
                'email' => $user->email,
                'role' => $user->academic_role,
            ]);

            // Auto-login the user
            Auth::login($user);
            $request->session()->regenerate();

            return redirect()->intended(route('author.dashboard'))->with([
                'success' => 'Registrasi berhasil! Selamat datang di E-Journal.',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Registration failed', [
                'error' => $e->getMessage(),
                'email' => $request->email,
            ]);

            return back()->withErrors([
                'email' => 'Terjadi kesalahan saat registrasi. Silakan coba lagi.',
            ])->onlyInput('email');
        }
    }

    /**
     * Log the user out of the application.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
