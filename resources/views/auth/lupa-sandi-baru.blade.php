@extends('layouts.auth')

@section('content')
<div class="auth-box glass">
    <h1>Buat Sandi Baru</h1>
    <form method="POST" action="{{ route('reset.new') }}">
        @csrf
        <div class="field">
            <label>Sandi baru</label>
            <input class="input" type="password" name="password" required autofocus>
            @error('password') <div class="error">{{ $message }}</div> @enderror
        </div>
        <div class="field">
            <label>Konfirmasi sandi</label>
            <input class="input" type="password" name="password_confirmation" required>
        </div>
        <button class="btn" type="submit">Simpan Sandi</button>
    </form>
</div>
@endsection