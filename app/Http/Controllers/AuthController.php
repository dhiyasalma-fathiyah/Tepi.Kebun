<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Login satu pintu: sistem memverifikasi kredensial, membaca role akun,
     * lalu mengarahkan ke dashboard admin atau area customer.
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->validated();
        $throttleKey = Str::transliterate(Str::lower($credentials['email']).'|'.$request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()
                ->withErrors(['email' => "Terlalu banyak percobaan masuk. Coba lagi dalam {$seconds} detik."])
                ->onlyInput('email');
        }

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($throttleKey, 60);

            return back()
                ->withErrors(['email' => 'Email atau kata sandi salah.'])
                ->onlyInput('email');
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();

        $user = $request->user();

        return $this->redirectByRole($request, $user)
            ->with('success', 'Selamat datang, '.$user->name.'!');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    /** Pendaftaran publik selalu membuat akun dengan role customer. */
    public function register(RegisterRequest $request): RedirectResponse
    {
        $user = new User($request->safe()->except('password_confirmation'));
        $user->role = User::ROLE_CUSTOMER;
        $user->save();

        Auth::login($user);
        $request->session()->regenerate();

        return $this->redirectByRole($request, $user)
            ->with('success', 'Akun berhasil dibuat. Selamat datang di Tepi Kebun, '.$user->name.'!');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda telah keluar.');
    }

    /**
     * Admin -> dashboard admin, customer -> akun saya.
     * Halaman tujuan sebelumnya (intended) hanya dipakai bila cocok dengan role-nya.
     */
    private function redirectByRole(Request $request, User $user): RedirectResponse
    {
        $intended = $request->session()->pull('url.intended');

        if ($intended) {
            $path = trim((string) parse_url($intended, PHP_URL_PATH), '/');
            $isAdminPath = $path === 'admin' || str_starts_with($path, 'admin/');
            $isAuthPath = in_array($path, ['login', 'daftar', 'logout'], true);

            if (! $isAuthPath && $isAdminPath === $user->isAdmin()) {
                return redirect()->to($intended);
            }
        }

        return redirect()->to($user->homeUrl());
    }
}
