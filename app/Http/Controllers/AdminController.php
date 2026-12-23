<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Post;
use App\Models\Report;
use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function users(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $role = $request->query('role', 'semua');

        $users = User::withCount('posts')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('username', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%");
                });
            })
            ->when(in_array($role, ['user', 'admin'], true), fn ($query) => $query->where('role', $role))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $totalUsers = User::count();
        $totalAdmins = User::where('role', 'admin')->count();
        $totalRegular = $totalUsers - $totalAdmins;

        return view('admin.pengguna', compact('users', 'q', 'role', 'totalUsers', 'totalAdmins', 'totalRegular'));
    }

    public function destroyUser(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Tidak dapat menghapus akun admin yang sedang digunakan.');
        }

        foreach ([$user->avatar, $user->banner] as $file) {
            if ($file) {
                Storage::disk('public')->delete($file);
            }
        }

        foreach ($user->posts as $post) {
            if ($post->foto) {
                Storage::disk('public')->delete($post->foto);
            }
        }

        $user->delete();

        return back()->with('status', 'Akun pengguna berhasil dihapus.');
    }

    public function laporan(Request $request)
    {
        $tab = $request->query('tab', 'aduan');
        $q = trim((string) $request->query('q', ''));
        $jenis = $request->query('jenis', 'semua');

        $totalReports = Report::count();
        $pendingReports = Report::where('status', 'pending')->count();
        $totalHilang = Post::where('jenis', 'kehilangan')->count();
        $totalDitemukan = Post::where('jenis', 'ditemukan')->count();

        $reports = Report::with('reporter')
            ->when($q !== '', function ($query) use ($q) {
                $query->where('reason', 'like', "%{$q}%")
                    ->orWhereHas('reporter', fn ($u) => $u->where('name', 'like', "%{$q}%")->orWhere('username', 'like', "%{$q}%"));
            })
            ->latest()
            ->paginate(12, ['*'], 'aduan_page')
            ->withQueryString();

        $postIds = $reports->where('target_type', 'post')->pluck('target_id')->unique();
        $commentIds = $reports->where('target_type', 'comment')->pluck('target_id')->unique();

        $postMap = Post::with('user')->whereIn('id', $postIds)->get()->keyBy('id');
        $commentMap = \App\Models\Comment::with(['user', 'post'])->whereIn('id', $commentIds)->get()->keyBy('id');

        $reports->getCollection()->transform(function ($r) use ($postMap, $commentMap) {
            if ($r->target_type === 'comment') {
                $c = $commentMap->get($r->target_id);
                $r->target_user_name = $c?->user?->name ?? 'User dihapus';
                $r->target_post_title = $c?->post?->judul ?: ($c?->content ? \Illuminate\Support\Str::limit($c->content, 30) : '-');
            } else {
                $p = $postMap->get($r->target_id);
                $r->target_user_name = $p?->user?->name ?? 'User dihapus';
                $r->target_post_title = $p?->judul ?: ($p?->deskripsi ? \Illuminate\Support\Str::limit($p->deskripsi, 34) : 'Postingan dihapus');
            }
            return $r;
        });

        $posts = Post::with(['user', 'images'])
            ->withCount('comments')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('judul', 'like', "%{$q}%")
                        ->orWhere('deskripsi', 'like', "%{$q}%")
                        ->orWhere('lokasi_nama', 'like', "%{$q}%");
                });
            })
            ->when(in_array($jenis, ['kehilangan', 'ditemukan'], true), fn ($query) => $query->where('jenis', $jenis))
            ->latest()
            ->paginate(12, ['*'], 'post_page')
            ->withQueryString();

        return view('admin.laporan', compact(
            'tab', 'q', 'jenis',
            'totalReports', 'pendingReports', 'totalHilang', 'totalDitemukan',
            'reports', 'posts'
        ));
    }

    public function updateReportStatus(Request $request, Report $report)
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,resolved,dismissed'],
        ]);

        $report->update(['status' => $data['status']]);

        return back()->with('status', 'Status aduan diperbarui.');
    }

    public function destroyReport(Report $report)
    {
        $report->delete();

        return back()->with('status', 'Aduan berhasil dihapus.');
    }

    public function destroyPost(Post $post)
    {
        if ($post->foto) {
            Storage::disk('public')->delete($post->foto);
        }
        foreach ($post->images as $img) {
            if ($img->path) {
                Storage::disk('public')->delete($img->path);
            }
        }
        $post->delete();

        return back()->with('status', 'Postingan berhasil dihapus.');
    }

    public function pemberitahuan()
    {
        $announcements = Announcement::with('user')->latest()->paginate(15);

        return view('admin.pemberitahuan', compact('announcements'));
    }

    public function storeAnnouncement(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:2000'],
            'type' => ['required', 'in:info,warning'],
        ]);

        Announcement::create([
            'user_id' => $request->user()->id,
            'title' => $data['title'],
            'message' => $data['message'],
            'type' => $data['type'],
        ]);

        return back()->with('status', 'Pemberitahuan berhasil dikirim ke semua pengguna.');
    }

    public function destroyAnnouncement(Announcement $announcement)
    {
        $announcement->delete();

        return back()->with('status', 'Pemberitahuan berhasil dihapus.');
    }

    public function cs(Request $request)
    {
        $status = $request->query('status', 'semua');
        $q = trim((string) $request->query('q', ''));

        $totalTickets = SupportTicket::count();
        $openTickets = SupportTicket::where('status', 'open')->count();
        $closedTickets = SupportTicket::where('status', 'closed')->count();

        $tickets = SupportTicket::with(['user', 'replier'])
            ->when(in_array($status, ['open', 'in_progress', 'closed'], true), fn ($query) => $query->where('status', $status))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('subject', 'like', "%{$q}%")
                        ->orWhere('message', 'like', "%{$q}%")
                        ->orWhere('guest_name', 'like', "%{$q}%")
                        ->orWhere('guest_email', 'like', "%{$q}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%"));
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.cs', compact('tickets', 'status', 'q', 'totalTickets', 'openTickets', 'closedTickets'));
    }

    public function replyTicket(Request $request, SupportTicket $ticket)
    {
        $data = $request->validate([
            'status' => ['required', 'in:open,in_progress,closed'],
            'admin_reply' => ['nullable', 'string', 'max:2000'],
        ]);

        $ticket->status = $data['status'];
        if (array_key_exists('admin_reply', $data) && trim((string) $data['admin_reply']) !== '') {
            $ticket->admin_reply = trim((string) $data['admin_reply']);
            $ticket->replied_by = $request->user()->id;
            $ticket->replied_at = now();
        }
        $ticket->save();

        return back()->with('status', 'Tiket Customer Service berhasil diperbarui.');
    }

    public function destroyTicket(SupportTicket $ticket)
    {
        if ($ticket->attachment) {
            Storage::disk('public')->delete($ticket->attachment);
        }
        $ticket->delete();

        return back()->with('status', 'Tiket berhasil dihapus.');
    }
}
