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
            'foto' => ['required', 'array', 'min:1', 'max:5'],
            'foto.*' => ['required', 'image', 'max:5120'],
            'lokasi_nama' => ['nullable', 'string', 'max:150'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'deskripsi' => ['required', 'string', 'max:3000'],
        ]);

        $firstPath = $request->file('foto')[0]->store('posting', 'public');

        $post = Post::create([
            'user_id' => $request->user()->id,
            'jenis' => $data['jenis'],
            'judul' => $data['judul'],
            'foto' => $firstPath,
            'lokasi_nama' => $data['lokasi_nama'] ?? null,
            'latitude' => $data['latitude'] ?? null,
            'longitude' => $data['longitude'] ?? null,
            'deskripsi' => $data['deskripsi'],
        ]);

        foreach ($request->file('foto') as $index => $file) {
            $path = $file->store('posting', 'public');
            $post->images()->create([
                'path' => $path,
                'order' => $index,
            ]);
        }

        return redirect()->route('beranda')->with('status', 'Postingan berhasil diunggah.');
    }

    public function update(Request $request, Post $post)
    {
        abort_if($post->user_id !== $request->user()->id, 403);

        $data = $request->validate([
            'deskripsi' => ['required', 'string', 'max:3000'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        $updateData = [
            'deskripsi' => $data['deskripsi'],
            'is_edited' => true,
        ];

        if (isset($data['latitude']) && isset($data['longitude'])) {
            $updateData['latitude'] = $data['latitude'];
            $updateData['longitude'] = $data['longitude'];
        }

        $post->update($updateData);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'post' => [
                    'id' => $post->id,
                    'deskripsi' => $post->deskripsi,
                    'is_edited' => true,
                    'latitude' => $post->latitude,
                    'longitude' => $post->longitude,
                ],
            ]);
        }

        return back()->with('status', 'Postingan berhasil diperbarui.');
    }

    public function destroy(Request $request, Post $post)
    {
        abort_if($post->user_id !== $request->user()->id, 403);

        if ($post->foto) {
            Storage::disk('public')->delete($post->foto);
        }

        foreach ($post->images as $image) {
            Storage::disk('public')->delete($image->path);
        }

        $post->delete();

        if ($request->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return back();
    }
}
