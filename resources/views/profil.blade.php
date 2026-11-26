@extends('layouts.app')

@section('content')
<div class="auth-box glass">
    <h1>Profil</h1>
    <p><b>Nama:</b> {{ auth()->user()->name }}</p>
    <p><b>Username:</b> {{ auth()->user()->username }}</p>
    <p><b>Email:</b> {{ auth()->user()->email }}</p>
    <p><b>No. HP:</b> {{ auth()->user()->no_hp }}</p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn" type="submit">Keluar</button>
    </form>
</div>
@endsection