@extends('layouts.app')

@section('content')
<div class="auth-box glass">
    <h1>Dashboard Admin</h1>
    <p>Halo, {{ auth()->user()->name }}.</p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn" type="submit">Keluar</button>
    </form>
</div>
@endsection