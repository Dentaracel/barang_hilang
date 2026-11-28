@extends('layouts.app')

@section('content')
@php $u = auth()->user(); @endphp
<div class="auth-box glass" style="max-width:520px; margin:2rem auto;">
    <h1>Edit Profil</h1>

    @if (session('status')) <p style="color:#9ff0b5;">{{ session('status') }}</p> @endif

    <form method="POST" action="{{ route('profil.update') }}" enctype="multipart/form-data">
        @csrf
        <div class="field">
            <label>Foto profil</label>
            <input class="input" type="file" name="avatar" accept="image/*">
            @error('avatar') <div class="error">{{ $message }}</div> @enderror
        </div>
        @if ($u->avatar)
            <div style="display:flex; align-items:center; gap:.75rem; margin-top:.6rem;">
                <img src="{{ asset('storage/'.$u->avatar) }}" alt="Foto profil"
                    style="width:56px; height:56px; border-radius:50%; object-fit:cover;">
                <label style="display:flex; gap:.5rem; font-size:.85rem; align-items:center;">
                    <input type="checkbox" name="hapus_avatar" value="1"> Hapus foto profil
                </label>
            </div>
        @endif
        <div class="field">
            <label>Banner profil</label>
            <input class="input" type="file" name="banner" accept="image/*">
            <small style="opacity:.6;">Maksimal 5 MB. Disarankan lebar (rasio sekitar 3:1).</small>
            @error('banner') <div class="error">{{ $message }}</div> @enderror
            @if ($u->banner)
                <label style="display:flex; gap:.5rem; margin-top:.5rem; font-size:.85rem;">
                    <input type="checkbox" name="hapus_banner" value="1"> Hapus banner (kembali ke ungu)
                </label>
            @endif
        </div>

        <div class="field">
            <label>Nama</label>
            <input class="input" name="name" value="{{ old('name', $u->name) }}" required>
            @error('name') <div class="error">{{ $message }}</div> @enderror
        </div>
        <div class="field">
            <label>Username</label>
            <input class="input" name="username" value="{{ old('username', $u->username) }}" required>
            @error('username') <div class="error">{{ $message }}</div> @enderror
        </div>
        <div class="field">
            <label>No. HP</label>
            <input class="input" type="tel" name="no_hp" value="{{ old('no_hp', $u->no_hp) }}" required>
            @error('no_hp') <div class="error">{{ $message }}</div> @enderror
        </div>
        <div class="field">
            <label>Email (tidak bisa diubah)</label>
            <input class="input" value="{{ $u->email }}" disabled>
        </div>
        <button class="btn" type="submit">Simpan</button>
    </form>

    <h2 style="margin:2rem 0 1rem; font-size:1.2rem;">Ganti Password</h2>
    <form method="POST" action="{{ route('profil.password') }}">
        @csrf
        <div class="field">
            <label>Password lama</label>
            <input class="input" type="password" name="current_password" required>
            @error('current_password') <div class="error">{{ $message }}</div> @enderror
        </div>
        <div class="field">
            <label>Password baru</label>
            <input class="input" type="password" name="password" required>
            @error('password') <div class="error">{{ $message }}</div> @enderror
        </div>
        <div class="field">
            <label>Konfirmasi password baru</label>
            <input class="input" type="password" name="password_confirmation" required>
        </div>
        <button class="btn" type="submit">Ganti Password</button>
    </form>

    <a href="{{ route('profil') }}" class="btn" style="display:block; text-align:center; text-decoration:none; margin-top:1rem;">Kembali</a>
</div>
@endsection