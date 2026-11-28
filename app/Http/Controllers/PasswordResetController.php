<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class PasswordResetController extends Controller
{
    // 1. Form email
    public function showEmail()
    {
        return view('auth.lupa-sandi');
    }

    public function sendCode(Request $request)
    {
        $data = $request->validate(['email' => 'required|email']);
        $user = User::where('email', $data['email'])->first();

        // Respons sama agar tidak membocorkan apakah email terdaftar
        if ($user && $user->password) {
            $this->sendOtp($user);
        }

        $request->session()->put('reset_email', $data['email']);
        return redirect()->route('reset.verify.form')
            ->with('status', 'Jika email terdaftar, kode sudah dikirim.');
    }

    private function sendOtp(User $user): void
    {
        $code = (string) random_int(100000, 999999);

        $user->update([
            'reset_code' => Hash::make($code),
            'reset_expires_at' => now()->addMinutes(10),
            'reset_attempts' => 0,
        ]);

        Mail::raw("Kode reset sandi Barang Hilang: {$code}\nBerlaku 10 menit. Abaikan jika bukan kamu.", function ($m) use ($user) {
            $m->to($user->email)->subject('Kode Reset Sandi');
        });
    }

    // 2. Verifikasi kode
    public function showVerify(Request $request)
    {
        abort_unless($request->session()->has('reset_email'), 403);
        return view('auth.lupa-sandi-kode');
    }

    public function verifyCode(Request $request)
    {
        $request->validate(['code' => 'required|digits:6']);

        $user = User::where('email', $request->session()->get('reset_email'))->first();

        if (! $user || ! $user->reset_code
            || now()->greaterThan($user->reset_expires_at)
            || $user->reset_attempts >= 5) {
            return back()->withErrors(['code' => 'Kode salah, kedaluwarsa, atau terlalu banyak percobaan.']);
        }

        if (! Hash::check($request->code, $user->reset_code)) {
            $user->increment('reset_attempts');
            return back()->withErrors(['code' => 'Kode salah.']);
        }

        $request->session()->put('reset_verified', $user->id);
        return redirect()->route('reset.new.form');
    }

    public function resend(Request $request)
    {
        $user = User::where('email', $request->session()->get('reset_email'))->first();
        if ($user && $user->password) {
            $this->sendOtp($user);
        }
        return back()->with('status', 'Jika email terdaftar, kode baru sudah dikirim.');
    }

    // 3. Sandi baru
    public function showNew(Request $request)
    {
        abort_unless($request->session()->has('reset_verified'), 403);
        return view('auth.lupa-sandi-baru');
    }

    public function saveNew(Request $request)
    {
        $user = User::find($request->session()->get('reset_verified'));
        abort_unless($user, 403);

        $data = $request->validate(['password' => 'required|min:8|confirmed']);

        $user->update(['password' => $data['password']]);
        $user->forceFill([
            'reset_code' => null,
            'reset_expires_at' => null,
            'reset_attempts' => 0,
            'remember_token' => null,   // putuskan sesi "ingat saya" lama
        ])->save();

        $request->session()->forget(['reset_email', 'reset_verified']);

        return redirect()->route('login')->with('status', 'Sandi berhasil diubah. Silakan masuk.');
    }
}