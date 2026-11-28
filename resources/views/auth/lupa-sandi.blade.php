@extends('layouts.auth')

@section('content')
<div class="auth-box glass">
    <h1>Lupa Sandi</h1>
    <p style="opacity:.8;">Masukkan email akunmu, kami kirim kode verifikasi.</p>

    <form method="POST" action="{{ url('/lupa-sandi') }}">
        @csrf
        <div class="field">
            <label>Email</label>
            <input class="input" type="email" name="email" value="{{ old('email') }}" required autofocus>
            @error('email') <div class="error">{{ $message }}</div> @enderror
        </div>
        <button class="btn" type="submit">Kirim Kode</button>
    </form>
    <p class="auth-note"><a href="{{ route('login') }}">Kembali ke login</a></p>
</div>
@endsection