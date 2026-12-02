@extends('layouts.app')

@section('content')
@php $u = auth()->user(); @endphp
<div class="glass" style="max-width:520px; margin:1.5rem auto; padding:1.8rem;">
    <h1 style="margin:0 0 1.2rem;">Edit profil</h1>

    <form method="POST" action="{{ route('profil.update') }}" enctype="multipart/form-data">
        @csrf

        <div class="field">
            <label>Foto profil</label>
            <input class="input" type="file" name="avatar" accept="image/*">
            <small style="opacity:.6;">Maksimal 2 MB (JPG, PNG, WEBP)</small>
            @error('avatar') <div class="error">{{ $message }}</div> @enderror
            @if ($u->avatar)
                <div style="display:flex; align-items:center; gap:.75rem; margin-top:.6rem;">
                    <img src="{{ asset('storage/'.$u->avatar) }}" alt="Foto profil"
                         style="width:56px; height:56px; border-radius:50%; object-fit:cover;">
                    <label style="display:flex; gap:.5rem; font-size:.85rem; align-items:center;">
                        <input type="checkbox" name="hapus_avatar" value="1"> Hapus foto profil
                    </label>
                </div>
            @endif
        </div>

        <div class="field">
            <label>Banner profil</label>
            <input class="input" type="file" name="banner" accept="image/*">
            <small style="opacity:.6;">Maksimal 5 MB. Disarankan gambar lebar (rasio sekitar 3:1).</small>
            @error('banner') <div class="error">{{ $message }}</div> @enderror
            @if ($u->banner)
                <div style="margin-top:.6rem;">
                    <img src="{{ asset('storage/'.$u->banner) }}" alt="Banner"
                         style="width:100%; height:80px; border-radius:12px; object-fit:cover;">
                    <label style="display:flex; gap:.5rem; font-size:.85rem; align-items:center; margin-top:.4rem;">
                        <input type="checkbox" name="hapus_banner" value="1"> Hapus banner
                    </label>
                </div>
            @endif
        </div>

        <button class="btn" type="submit">Simpan</button>
    </form>
</div>
@endsection