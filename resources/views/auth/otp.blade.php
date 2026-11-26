@extends('layouts.auth')

@section('content')
<div class="auth-box glass">
    <h1>Verifikasi Email</h1>
    <p style="opacity:.8;">Masukkan kode 6 digit yang dikirim ke emailmu.</p>

    @if (session('status')) <p style="color:#9ff0b5;">{{ session('status') }}</p> @endif

    <form method="POST" action="{{ route('otp.verify') }}">
        @csrf
        <div class="field">
            <input class="input" type="text" name="code" inputmode="numeric" maxlength="6" autofocus required
                   style="text-align:center; letter-spacing:.5rem; font-size:1.4rem;">
            @error('code') <div class="error">{{ $message }}</div> @enderror
        </div>
        <button class="btn" type="submit">Verifikasi</button>
    </form>

    <form method="POST" action="{{ route('otp.resend') }}" style="margin-top:.75rem;">
        @csrf
        <button class="btn" type="submit" style="background:transparent;">Kirim ulang kode</button>
    </form>
</div>
@endsection