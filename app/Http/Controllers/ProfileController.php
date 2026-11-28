<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profil.edit');
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name'     => 'required|string|max:60',
            'username' => ['required', 'alpha_dash', 'min:3', 'max:30', Rule::unique('users', 'username')->ignore($user->id)],
            'no_hp'    => ['required', 'regex:/^(\+62|62|0)8[0-9]{8,12}$/'],
            'avatar'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'banner'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'no_hp.regex'  => 'Format nomor HP tidak valid. Contoh: 081234567890',
            'avatar.max'   => 'Ukuran foto profil maksimal 2 MB.',
            'banner.max'   => 'Ukuran banner maksimal 5 MB.',
        ]);

        foreach (['avatar' => 'avatars', 'banner' => 'banners'] as $field => $folder) {
            if ($request->hasFile($field)) {
                if ($user->$field) {
                    Storage::disk('public')->delete($user->$field);
                }
                $data[$field] = $request->file($field)->store($folder, 'public');
            } elseif ($request->boolean('hapus_' . $field) && $user->$field) {
                Storage::disk('public')->delete($user->$field);
                $data[$field] = null;
            } else {
                unset($data[$field]);
            }
        }

        // Hapus banner (kembali ke ungu)
        if ($request->boolean('hapus_banner') && $user->banner && ! $request->hasFile('banner')) {
            Storage::disk('public')->delete($user->banner);
            $data['banner'] = null;
        }

        $user->update($data);

        return redirect()->route('profil')->with('status', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|min:8|confirmed|different:current_password',
        ]);

        $user = $request->user();

        if (! Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password lama salah.']);
        }

        $user->update(['password' => $request->password]);

        return back()->with('status', 'Password berhasil diganti.');
    }
}