<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Events\MessagesRead;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class ChatController extends Controller
{
    public function index(Request $request): View
    {
        Cache::remember(
            'chat:last_prune',
            now()->addHour(),
            fn () => Message::pruneExpired()
        );

        $userId = (int) $request->user()->id;

        $conversations = Conversation::query()
            ->where(function ($q) use ($userId) {
                $q->where('user_one_id', $userId)
                    ->orWhere('user_two_id', $userId);
            })
            ->whereNotNull('last_message_at')
            ->with([
                'userOne:id,name,username,avatar',
                'userTwo:id,name,username,avatar',
                'latestActiveMessage',
            ])
            ->withCount([
                'activeMessages as unread_count' => fn ($q) => $q
                    ->where('sender_id', '!=', $userId)
                    ->whereNull('read_at'),
            ])
            ->orderByDesc('last_message_at')
            ->get();

        return view('chat.index', compact('conversations'));
    }

    public function show(Request $request, string $username): View|RedirectResponse
    {
        $authUser = $request->user();
        $target = User::where('username', $username)->firstOrFail();

        if ((int) $target->id === (int) $authUser->id) {
            return redirect()->route('chat.index');
        }

        $conversation = Conversation::findOrCreateBetween((int) $authUser->id, (int) $target->id);

        $updated = $conversation->activeMessages()
            ->where('sender_id', $target->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        if ($updated > 0) {
            broadcast(new MessagesRead((int) $conversation->id, (int) $authUser->id))->toOthers();
        }

        $messages = $conversation->activeMessages()
            ->orderBy('created_at')
            ->orderBy('id')
            ->get();

        return view('chat.show', compact('conversation', 'target', 'messages'));
    }

    public function send(Request $request, Conversation $conversation): JsonResponse
    {
        $userId = (int) $request->user()->id;
        abort_unless($conversation->hasParticipant($userId), 403);

        $validated = $request->validate([
            'body' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $body = isset($validated['body']) ? trim($validated['body']) : '';
        $body = $body === '' ? null : $body;

        if ($body === null && ! $request->hasFile('image')) {
            return response()->json(['message' => 'Pesan atau foto tidak boleh kosong.'], 422);
        }

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('chat', 'public')
            : null;

        $message = $conversation->messages()->create([
            'sender_id' => $userId,
            'body' => $body,
            'image_path' => $imagePath,
            'expires_at' => now()->addHours(Message::EXPIRATION_HOURS),
        ]);

        $conversation->update(['last_message_at' => $message->created_at]);

        broadcast(new MessageSent($message));

        return response()->json([
            'message' => [
                'id' => $message->id,
                'conversation_id' => $message->conversation_id,
                'sender_id' => $message->sender_id,
                'body' => $message->body,
                'image_url' => $message->image_url,
                'time_formatted' => $message->created_at->timezone('Asia/Jakarta')->format('H:i'),
                'created_at' => $message->created_at->toIso8601String(),
            ],
        ], 201);
    }

    public function markRead(Request $request, Conversation $conversation): JsonResponse
    {
        $userId = (int) $request->user()->id;
        abort_unless($conversation->hasParticipant($userId), 403);

        $updated = $conversation->activeMessages()
            ->where('sender_id', '!=', $userId)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        if ($updated > 0) {
            broadcast(new MessagesRead((int) $conversation->id, $userId))->toOthers();
        }

        return response()->json(['ok' => true]);
    }
}
