<?php

namespace App\Http\Controllers;

use App\Models\SupportTicket;
use Illuminate\Http\Request;

class SupportTicketController extends Controller
{
    public function mine(Request $request)
    {
        $tickets = SupportTicket::where('user_id', $request->user()->id)
            ->latest()
            ->limit(20)
            ->get()
            ->map(fn (SupportTicket $t) => [
                'id' => $t->id,
                'category' => $t->category,
                'subject' => $t->subject,
                'message' => $t->message,
                'attachment_url' => $t->attachment ? asset('storage/'.$t->attachment) : null,
                'status' => $t->status,
                'admin_reply' => $t->admin_reply,
                'replied_at' => $t->replied_at?->diffForHumans(),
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
            'status' => 'open',
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Pesan berhasil dikirim ke Customer Service.',
                'ticket' => $ticket,
            ], 201);
        }

        return back()->with('status', 'Pesan berhasil dikirim ke Customer Service.');
    }
}
