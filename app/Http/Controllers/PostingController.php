<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostingController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'jenis' => ['required', 'in:kehilangan,ditemukan'],
            'judul' => ['required', 'string', 'max:120'],
            'foto' => ['required', 'image', 'max:5120'],
            'lokasi_nama' => ['nullable', 'string', 'max:150'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'deskripsi' => ['required', 'string', 'max:1000'],
        ]);

        $path = $request->file('foto')->store('posting', 'public');

        Post::create([
            'user_id' => $request->user()->id,
            'jenis' => $data['jenis'],
            'judul' => $data['judul'],
            'foto' => $path,
            'lokasi_nama' => $data['lokasi_nama'] ?? null,
            'latitude' => $data['latitude'] ?? null,
            'longitude' => $data['longitude'] ?? null,
            'deskripsi' => $data['deskripsi'],
        ]);

        return back()->with('status', 'Postingan berhasil diunggah.');
    }

    public function destroy(Request $request, Post $post)
    {
        abort_if($post->user_id !== $request->user()->id, 403);

        if ($post->foto) {
            Storage::disk('public')->delete($post->foto);
        }

        $post->delete();

        return back();
    }
}
