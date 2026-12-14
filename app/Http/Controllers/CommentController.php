<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\CommentVote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CommentController extends Controller
{
    public function index($postId)
    {
        $userId = auth()->id();
        
        $comments = Comment::where('post_id', $postId)
            ->with(['user', 'parent.user'])
            ->orderByDesc('is_pinned')
            ->latest()
            ->get()
            ->map(function ($comment) use ($userId) {
                $userVote = CommentVote::where('comment_id', $comment->id)
                    ->where('user_id', $userId)
                    ->first();
                
                return [
                    'id' => $comment->id,
                    'parent_id' => $comment->parent_id,
                    'reply_to' => $comment->parent?->user?->username,
                    'content' => $comment->content,
                    'likes' => $comment->likes,
                    'dislikes' => $comment->dislikes,
                    'is_pinned' => (bool) $comment->is_pinned,
                    'is_edited' => (bool) $comment->is_edited,
                    'created_at' => $comment->created_at,
                    'user_vote' => $userVote ? $userVote->type : null,
                    'user' => [
                        'id' => $comment->user->id,
                        'name' => $comment->user->name,
                        'username' => $comment->user->username,
                        'avatar' => $comment->user->avatar,
                    ],
                ];
            });

        return response()->json([
            'success' => true,
            'comments' => $comments,
        ]);
    }

    public function store(Request $request, $postId)
    {
        $request->validate([
            'content' => ['required', 'string', 'max:500'],
            'parent_id' => ['nullable', 'exists:comments,id'],
        ]);

        $comment = Comment::create([
            'post_id' => $postId,
            'user_id' => $request->user()->id,
            'parent_id' => $request->parent_id,
            'content' => $request->content,
        ]);

        $comment->load(['user', 'parent.user']);

        return response()->json([
            'success' => true,
            'comment' => [
                'id' => $comment->id,
                'parent_id' => $comment->parent_id,
                'reply_to' => $comment->parent?->user?->username,
                'content' => $comment->content,
                'likes' => $comment->likes,
                'dislikes' => $comment->dislikes,
                'is_edited' => false,
                'created_at' => $comment->created_at,
                'user' => [
                    'id' => $comment->user->id,
                    'name' => $comment->user->name,
                    'username' => $comment->user->username,
                    'avatar' => $comment->user->avatar,
                ],
            ],
        ]);
    }

    public function vote(Request $request, $commentId)
    {
        $request->validate([
            'type' => ['required', 'in:like,dislike'],
        ]);

        $type = $request->type;
        $userId = $request->user()->id;

        DB::beginTransaction();
        try {
            $vote = CommentVote::where('comment_id', $commentId)
                ->where('user_id', $userId)
                ->first();

            $comment = Comment::findOrFail($commentId);

            if ($vote) {
                if ($vote->type === $type) {
                    if ($type === 'like') $comment->decrement('likes');
                    if ($type === 'dislike') $comment->decrement('dislikes');
                    $vote->delete();
                    $newVote = null;
                } else {
                    if ($vote->type === 'like') $comment->decrement('likes');
                    if ($vote->type === 'dislike') $comment->decrement('dislikes');
                    
                    $vote->type = $type;
                    $vote->save();
                    
                    if ($type === 'like') $comment->increment('likes');
                    if ($type === 'dislike') $comment->increment('dislikes');
                    $newVote = $type;
                }
            } else {
                CommentVote::create([
                    'comment_id' => $commentId,
                    'user_id' => $userId,
                    'type' => $type,
                ]);
                
                if ($type === 'like') $comment->increment('likes');
                if ($type === 'dislike') $comment->increment('dislikes');
                $newVote = $type;
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'likes' => $comment->likes,
                'dislikes' => $comment->dislikes,
                'user_vote' => $newVote,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses vote',
            ], 500);
        }
    }

    public function update(Request $request, Comment $comment)
    {
        abort_unless($comment->user_id === $request->user()->id, 403);

        $request->validate([
            'content' => ['required', 'string', 'max:500'],
        ]);

        $comment->update([
            'content' => $request->content,
            'is_edited' => true,
        ]);

        return response()->json([
            'success' => true,
            'comment' => [
                'id' => $comment->id,
                'content' => $comment->content,
                'is_edited' => true,
            ],
        ]);
    }

    public function destroy(Request $request, Comment $comment)
    {
        abort_unless($comment->user_id === $request->user()->id, 403);
        $comment->delete();

        return response()->json(['success' => true]);
    }

    public function pin(Request $request, Comment $comment)
    {
        abort_unless($comment->post && $comment->post->user_id === $request->user()->id, 403);

        $comment->update(['is_pinned' => ! $comment->is_pinned]);

        return response()->json([
            'success' => true,
            'is_pinned' => (bool) $comment->is_pinned,
        ]);
    }
}

