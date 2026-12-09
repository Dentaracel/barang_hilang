<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\LoginHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    // ---------- LOGIN + OTP ----------
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $data['email'])->first();

        if (! $user || ! $user->password || ! Hash::check($data['password'], $user->password)) {
            $this->recordLogin($request, $user, $data['email'], 'password_otp', false);
            return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
        }

        $this->sendOtp($user);
        $request->session()->put('otp_user_id', $user->id);

        return redirect()->route('otp.form');
    }

    private function sendOtp(User $user): void
    {
        $code = (string) random_int(100000, 999999);

        $user->update([
            'otp_code' => Hash::make($code),
            'otp_expires_at' => now()->addMinutes(5),
            'otp_attempts' => 0,
        ]);

        Mail::raw("Kode verifikasi Barang Hilang: {$code}\nBerlaku 5 menit. Jangan bagikan kode ini.", function ($m) use ($user) {
            $m->to($user->email)->subject('Kode Verifikasi Login');
        });
    }

    private function recordLogin(Request $request, ?User $user, string $email, string $method, bool $success = true): void
{
    LoginHistory::create([
        'user_id'    => $user?->id,
        'email'      => $email,
        'method'     => $method,
        'success'    => $success,
        'ip_address' => $request->ip(),
        'user_agent' => substr((string) $request->userAgent(), 0, 500),
    ]);
}

    public function showOtp(Request $request)
    {
        abort_unless($request->session()->has('otp_user_id'), 403);
        return view('auth.otp');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate(['code' => 'required|digits:6']);

        $user = User::find($request->session()->get('otp_user_id'));
        if (! $user) {
            return redirect()->route('login');
        }

        if (! $user->otp_code || now()->greaterThan($user->otp_expires_at) || $user->otp_attempts >= 5) {
            return back()->withErrors(['code' => 'Kode kedaluwarsa atau terlalu banyak percobaan. Kirim ulang kode.']);
        }

        if (! Hash::check($request->code, $user->otp_code)) {
            $user->increment('otp_attempts');
            return back()->withErrors(['code' => 'Kode salah.']);
        }

        $user->update(['otp_code' => null, 'otp_expires_at' => null, 'otp_attempts' => 0]);
        $request->session()->forget('otp_user_id');

        Auth::login($user, true);
        $request->session()->regenerate();
        $this->recordLogin($request, $user, $user->email, 'password_otp');

        return redirect()->route($user->isAdmin() ? 'admin.dashboard' : 'beranda');
    }

    public function resendOtp(Request $request)
    {
        $user = User::find($request->session()->get('otp_user_id'));
        abort_unless($user, 403);

        $this->sendOtp($user);
        return back()->with('status', 'Kode baru sudah dikirim.');
    }

    // ---------- GOOGLE (REGISTRASI) ----------
    public function googleRedirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function googleCallback(Request $request)
    {
        $g = Socialite::driver('google')->user();

        $user = User::where('google_id', $g->getId())
            ->orWhere('email', $g->getEmail())
            ->first();

        if ($user && $user->username && $user->password) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Akun sudah terdaftar, silakan login dengan email dan password.']);
        }

        if (! $user) {
            $user = User::create([
                'name' => $g->getName(),
                'email' => $g->getEmail(),
                'google_id' => $g->getId(),
            ]);
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        Auth::login($user, true);
        $request->session()->regenerate();
        $this->recordLogin($request, $user, $user->email, 'google');

        return redirect()->route('lengkapi');
    }

    // ---------- LENGKAPI AKUN ----------
    public function showLengkapi()
    {
        return view('auth.lengkapi');
    }

    public function lengkapi(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|alpha_dash|min:3|max:30|unique:users,username',
            'no_hp'    => ['required', 'regex:/^(\+62|62|0)8[0-9]{8,12}$/'],
            'password' => 'required|min:8|confirmed',
        ], [
            'no_hp.regex' => 'Format nomor HP tidak valid. Contoh: 081234567890',
        ]);

        $request->user()->update([
            'username' => $data['username'],
            'no_hp'    => $data['no_hp'],
            'password' => $data['password'],
        ]);

        return redirect()->route('beranda');
    }

    // ---------- LOGOUT ----------
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}