<?php

namespace App\Http\Controllers;

use App\Models\SearchHistory;
use App\Models\User;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $users = collect();

        if (mb_strlen($q) >= 2) {
            $like = '%' . addcslashes($q, '%_\\') . '%';
            $users = User::whereNotNull('username')
                ->where(fn ($w) => $w->where('name', 'like', $like)->orWhere('username', 'like', $like))
                ->orderBy('name')
                ->limit(30)
                ->get(['id', 'name', 'username', 'avatar']);
        }

        $history = $request->user()->searchHistories()
            ->with('viewed:id,name,username,avatar')
            ->latest('updated_at')
            ->limit(10)
            ->get()
            ->filter(fn ($h) => $h->viewed && $h->viewed->username);

        return view('pencarian.index', compact('q', 'users', 'history'));
    }

    public function show(Request $request, string $username)
    {
        $user = User::where('username', $username)->firstOrFail();

        if ($user->id !== $request->user()->id) {
            $h = SearchHistory::firstOrCreate([
                'user_id' => $request->user()->id,
                'viewed_user_id' => $user->id,
            ]);
            $h->touch();
        }

        $hilang = collect();
        $ditemukan = collect();

        if (\Schema::hasTable('barangs')) {
            $hilang = $user->barangs()->where('status', 'hilang')->latest()->get();
            $ditemukan = $user->barangs()->where('status', 'ditemukan')->latest()->get();
        }

        return view('pencarian.profil', compact('user', 'hilang', 'ditemukan'));
    }

    public function destroy(Request $request, SearchHistory $history)
    {
        abort_unless($history->user_id === $request->user()->id, 403);
        $history->delete();
        return back();
    }

    public function clear(Request $request)
    {
        $request->user()->searchHistories()->delete();
        return back();
    }
}