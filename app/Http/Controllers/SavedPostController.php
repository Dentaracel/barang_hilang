<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SavedPostController extends Controller
{
    public function index(Request $request)
    {
        $jenis = $request->query('jenis', 'semua');

        $savedIds = DB::table('saved_posts')
            ->where('user_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->pluck('post_id');

        $posts = Post::with(['user', 'images'])
            ->whereIn('id', $savedIds)
            ->when(in_array($jenis, ['kehilangan', 'ditemukan'], true), fn ($q) => $q->where('jenis', $jenis))
            ->get()
            ->sortBy(fn ($p) => $savedIds->search($p->id))
            ->values();

        return view('tersimpan.index', compact('posts', 'jenis'));
    }

    public function toggle(Request $request, Post $post)
    {
        $userId = $request->user()->id;

        $exists = DB::table('saved_posts')
            ->where('user_id', $userId)
            ->where('post_id', $post->id)
            ->exists();

        if ($exists) {
            DB::table('saved_posts')
                ->where('user_id', $userId)
                ->where('post_id', $post->id)
                ->delete();
            $saved = false;
        } else {
            DB::table('saved_posts')->insert([
                'user_id' => $userId,
                'post_id' => $post->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $saved = true;
        }

        return response()->json([
            'success' => true,
            'saved' => $saved,
        ]);
    }
}
