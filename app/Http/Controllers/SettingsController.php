<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class SettingsController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'info');
        if (! in_array($tab, ['info', 'keamanan', 'laporan', 'panduan'])) {
            $tab = 'info';
        }

        $hilang = collect();
        $ditemukan = collect();
        if ($tab === 'laporan' && Schema::hasTable('barangs')) {
            $hilang = $request->user()->barangs()->where('status', 'hilang')->latest()->get();
            $ditemukan = $request->user()->barangs()->where('status', 'ditemukan')->latest()->get();
        }

        return view('pengaturan.index', compact('tab', 'hilang', 'ditemukan'));
    }

    public function updateInfo(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name'     => 'required|string|max:60',
            'username' => ['required', 'alpha_dash', 'min:3', 'max:30', Rule::unique('users', 'username')->ignore($user->id)],
            'no_hp'    => ['required', 'regex:/^(\+62|62|0)8[0-9]{8,12}$/'],
        ], ['no_hp.regex' => 'Format nomor HP tidak valid. Contoh: 081234567890']);

        $user->update($data);

        return redirect()->route('pengaturan', ['tab' => 'info'])->with('status', 'Informasi diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $request->validateWithBag('updatePassword', [
            'current_password' => 'required',
            'password'         => 'required|min:8|confirmed|different:current_password',
        ]);

        $user = $request->user();

        if (! Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Sandi lama salah.'], 'updatePassword');
        }

        $user->update(['password' => $request->password]);

        return redirect()->route('pengaturan', ['tab' => 'keamanan'])->with('status', 'Sandi berhasil diganti.');
    }

    public function destroy(Request $request)
    {
        $request->validateWithBag('deleteAccount', ['password' => 'required']);

        $user = $request->user();

        if (! Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'Sandi salah.'], 'deleteAccount');
        }

        foreach ([$user->avatar, $user->banner] as $file) {
            if ($file) {
                Storage::disk('public')->delete($file);
            }
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $user->delete();

        return redirect()->route('login')->with('status', 'Akun berhasil dihapus.');
    }
}