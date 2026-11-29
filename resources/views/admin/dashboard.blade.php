@extends('layouts.admin')

@section('content')
<div class="glass" style="max-width:720px; margin:1.5rem auto; padding:2rem;">
    <h1>Dashboard Admin</h1>
    <p>Halo, {{ auth()->user()->name }}.</p>

    <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:1rem; margin:1.5rem 0;">
        <div class="glass" style="padding:1.25rem;">
            <div style="opacity:.7; font-size:.85rem;">Total Pengguna</div>
            <div style="font-size:1.8rem; font-weight:700;">{{ \App\Models\User::count() }}</div>
        </div>
        <div class="glass" style="padding:1.25rem;">
            <div style="opacity:.7; font-size:.85rem;">Admin</div>
            <div style="font-size:1.8rem; font-weight:700;">{{ \App\Models\User::where('role', 'admin')->count() }}</div>
        </div>
    </div>
</div>
@endsection