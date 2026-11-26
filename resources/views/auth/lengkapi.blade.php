@extends('layouts.auth')

@section('content')
<div class="auth-box glass">
    <h1>Lengkapi Akun</h1>
    <p style="opacity:.8;">Halo {{ auth()->user()->name }}, buat username dan password untuk akunmu.</p>

    <form method="POST" action="{{ url('/lengkapi-akun') }}">
        @csrf
        <div class="field">
            <label>Username</label>
            <input class="input" name="username" value="{{ old('username') }}" required>
            @error('username') <div class="error">{{ $message }}</div> @enderror
        </div>
        <div class="field">
            <label>No. WhatsApp / Telepon</label>
            <input class="input" type="tel" name="no_hp" value="{{ old('no_hp') }}" placeholder="081234567890" required>
            @error('no_hp') <div class="error">{{ $message }}</div> @enderror
        </div>
        <div class="field">
            <label>Password</label>
            <input class="input" type="password" name="password" required>
            @error('password') <div class="error">{{ $message }}</div> @enderror
        </div>
        <div class="field">
            <label>Konfirmasi Password</label>
            <input class="input" type="password" name="password_confirmation" required>
        </div>
        <button class="btn" type="submit">Simpan</button>
    </form>
</div>
@endsection