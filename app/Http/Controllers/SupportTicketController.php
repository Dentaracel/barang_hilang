<?php

namespace App\Http\Controllers;

use App\Events\SupportMessageSent;
use App\Models\SupportMessage;
use App\Models\SupportTicket;
use Illuminate\Http\Request;

class SupportTicketController extends Controller
{
    public function mine(Request $request)
    {
        $tickets = SupportTicket::where('user_id', $request->user()->id)
            ->latest()
            ->limit(25)
            ->get()
            ->map(fn (SupportTicket $t) => [
                'id' => $t->id,
                'category' => $t->category,
                'subject' => $t->subject,
                'message' => $t->message,
                'attachment_url' => $t->attachment ? asset('storage/'.$t->attachment) : null,
                'status' => $t->status,
                'chat_url' => route('cs.chat.show', $t),
                'time_ago' => $t->created_at?->diffForHumans(),
            ]);

        return response()->json(['tickets' => $tickets]);
    }

    public function store(Request $request)
    {
        $rules = [
            'category' => ['required', 'in:teknis,akun,laporan,lainnya'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:2000'],
            'attachment' => ['nullable', 'image', 'max:2048'],
        ];

        if (! $request->user()) {
            $rules['guest_name'] = ['required', 'string', 'max:100'];
            $rules['guest_email'] = ['required', 'email', 'max:150'];
        }

        $data = $request->validate($rules);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('support', 'public');
        }

        $ticket = SupportTicket::create([
            'user_id' => $request->user()?->id,
            'guest_name' => $data['guest_name'] ?? null,
            'guest_email' => $data['guest_email'] ?? null,
            'category' => $data['category'],
            'subject' => $data['subject'],
            'message' => $data['message'],
            'attachment' => $attachmentPath,
            'status' => 'pending',
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Pesan berhasil dikirim. Menunggu persetujuan admin.',
                'ticket' => $ticket,
                'chat_url' => $request->user() ? route('cs.chat.show', $ticket) : null,
            ], 201);
        }

        if ($request->user()) {
            return redirect()->route('cs.chat.show', $ticket)->with('status', 'Pesan berhasil dikirim. Menunggu persetujuan admin.');
        }

        return back()->with('status', 'Pesan berhasil dikirim. Menunggu persetujuan admin.');
    }

    public function showChat(Request $request, SupportTicket $ticket)
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || $ticket->user_id === $user->id, 403);

        $ticket->load(['user', 'messages.user']);

        return view('cs.chat', compact('ticket'));
    }

    public function sendMessage(Request $request, SupportTicket $ticket)
    {
        $user = $request->user();
        $isAdmin = $user->isAdmin();
        abort_unless($isAdmin || $ticket->user_id === $user->id, 403);

        if (! $isAdmin && $ticket->status !== 'approved') {
            return back()->with('error', 'Anda tidak dapat mengirim pesan saat ini.');
        }

        if ($isAdmin && in_array($ticket->status, ['rejected', 'closed'], true)) {
            return back()->with('error', 'Chat ini sudah ditutup atau ditolak.');
        }

        $data = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $message = SupportMessage::create([
            'support_ticket_id' => $ticket->id,
            'user_id' => $user->id,
            'body' => trim($data['body']),
            'is_admin' => $isAdmin,
        ]);

        event(new SupportMessageSent($message));

        if ($request->expectsJson()) {
            return response()->json([
                'id' => $message->id,
                'support_ticket_id' => $message->support_ticket_id,
                'user_id' => $message->user_id,
                'is_admin' => $message->is_admin,
                'sender_name' => $isAdmin ? 'Admin' : $user->name,
                'body' => $message->body,
                'time_formatted' => $message->created_at?->timezone('Asia/Jakarta')->format('H:i'),
            ], 201);
        }

        return back();
    }
}
