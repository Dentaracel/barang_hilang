<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RatingController extends Controller
{
    public function store(Request $request, Post $post)
    {
        abort_if($post->user_id === $request->user()->id, 403);

        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        DB::table('post_ratings')->updateOrInsert(
            ['user_id' => $request->user()->id, 'post_id' => $post->id],
            ['rating' => $data['rating'], 'updated_at' => now(), 'created_at' => now()]
        );

        $stats = DB::table('post_ratings')
            ->where('post_id', $post->id)
            ->selectRaw('AVG(rating) as avg_rating, COUNT(*) as total')
            ->first();

        return response()->json([
            'success' => true,
            'avg' => number_format((float) ($stats->avg_rating ?? 0), 1),
            'count' => (int) ($stats->total ?? 0),
            'user_rating' => (int) $data['rating'],
        ]);
    }
}
