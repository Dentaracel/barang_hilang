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

        $request->validate([
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'banner' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'avatar.max' => 'Ukuran foto profil maksimal 2 MB.',
            'banner.max' => 'Ukuran banner maksimal 5 MB.',
        ]);

        $data = [];

        foreach (['avatar' => 'avatars', 'banner' => 'banners'] as $field => $folder) {
            if ($request->hasFile($field)) {
                if ($user->$field) {
                    Storage::disk('public')->delete($user->$field);
                }
                $data[$field] = $request->file($field)->store($folder, 'public');
            } elseif ($request->boolean('hapus_' . $field) && $user->$field) {
                Storage::disk('public')->delete($user->$field);
                $data[$field] = null;
            }
        }

        if ($data) {
            $user->update($data);
        }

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