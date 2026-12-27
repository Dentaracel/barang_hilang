<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\PostingController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SavedPostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SupportTicketController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('welcome'))->name('home');

Route::get('/beranda', function (\Illuminate\Http\Request $request) {
    $q = trim((string) $request->query('q', ''));
    $jenis = $request->query('jenis', 'semua');

    $posts = \App\Models\Post::with('user', 'images')
        ->when($q !== '', fn ($query) => $query->where('judul', 'like', "%{$q}%"))
        ->when(in_array($jenis, ['kehilangan', 'ditemukan'], true), fn ($query) => $query->where('jenis', $jenis))
        ->latest()
        ->limit(20)
        ->get();

    return view('Beranda_login.index', compact('posts', 'q', 'jenis'));
})->middleware('auth')->name('beranda');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');

    Route::get('/otp', [AuthController::class, 'showOtp'])->name('otp.form');
    Route::post('/otp', [AuthController::class, 'verifyOtp'])->middleware('throttle:10,1')->name('otp.verify');
    Route::post('/otp/kirim-ulang', [AuthController::class, 'resendOtp'])->middleware('throttle:3,1')->name('otp.resend');

    Route::get('/auth/google', [AuthController::class, 'googleRedirect'])->name('google.redirect');
    Route::get('/auth/google/callback', [AuthController::class, 'googleCallback']);

    Route::get('/lupa-sandi', [PasswordResetController::class, 'showEmail'])->name('reset.email');
    Route::post('/lupa-sandi', [PasswordResetController::class, 'sendCode'])->middleware('throttle:5,1');
    Route::get('/lupa-sandi/verifikasi', [PasswordResetController::class, 'showVerify'])->name('reset.verify.form');
    Route::post('/lupa-sandi/verifikasi', [PasswordResetController::class, 'verifyCode'])->middleware('throttle:10,1')->name('reset.verify');
    Route::post('/lupa-sandi/kirim-ulang', [PasswordResetController::class, 'resend'])->middleware('throttle:3,1')->name('reset.resend');
    Route::get('/lupa-sandi/baru', [PasswordResetController::class, 'showNew'])->name('reset.new.form');
    Route::post('/lupa-sandi/baru', [PasswordResetController::class, 'saveNew'])->name('reset.new');
});

Route::post('/posting', [PostingController::class, 'store'])->middleware('auth')->name('posting.store');
Route::put('/posting/{post}', [PostingController::class, 'update'])->middleware('auth')->name('posting.update');
Route::delete('/posting/{post}', [PostingController::class, 'destroy'])->middleware('auth')->name('posting.destroy');
Route::post('/posting/{post}/rating', [RatingController::class, 'store'])->middleware('auth')->name('posting.rating');
Route::post('/reports', [ReportController::class, 'store'])->middleware('auth')->name('reports.store');

Route::get('/tersimpan', [SavedPostController::class, 'index'])->middleware('auth')->name('tersimpan.index');
Route::post('/tersimpan/{post}', [SavedPostController::class, 'toggle'])->middleware('auth')->name('tersimpan.toggle');

Route::post('/comments/{post}', [CommentController::class, 'store'])->middleware('auth')->name('comments.store');
Route::post('/comments/{comment}/vote', [CommentController::class, 'vote'])->middleware('auth')->name('comments.vote');
Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->middleware('auth')->name('comments.destroy');
Route::post('/comments/{comment}/pin', [CommentController::class, 'pin'])->middleware('auth')->name('comments.pin');
Route::put('/comments/{comment}', [CommentController::class, 'update'])->middleware('auth')->name('comments.update');

Route::get('/api/posts/{post}/comments', [CommentController::class, 'index'])->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/lengkapi-akun', [AuthController::class, 'showLengkapi'])->name('lengkapi');
    Route::post('/lengkapi-akun', [AuthController::class, 'lengkapi']);

    Route::get('/pencarian', [SearchController::class, 'index'])->name('pencarian');
    Route::delete('/pencarian/riwayat/{history}', [SearchController::class, 'destroy'])->name('pencarian.riwayat.hapus');
    Route::delete('/pencarian/riwayat', [SearchController::class, 'clear'])->name('pencarian.riwayat.bersih');
    Route::get('/u/{username}', [SearchController::class, 'show'])->name('profil.publik');

    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/{username}', [ChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/{conversation}/messages', [ChatController::class, 'send'])->name('chat.send');
    Route::post('/chat/{conversation}/read', [ChatController::class, 'markRead'])->name('chat.read');

    Route::get('/profil', function () {
            if (! auth()->user()->username || ! auth()->user()->password || ! auth()->user()->no_hp) {
                return redirect()->route('lengkapi');
            }
        return view('profil.index');
    })->name('profil');

    Route::get('/profil/edit', [ProfileController::class, 'edit'])->name('profil.edit');
    Route::post('/profil/edit', [ProfileController::class, 'update'])->name('profil.update');
    Route::post('/profil/password', [ProfileController::class, 'updatePassword'])->name('profil.password');

    Route::get('/pengaturan', [SettingsController::class, 'index'])->name('pengaturan');
    Route::post('/pengaturan/info', [SettingsController::class, 'updateInfo'])->name('pengaturan.info');
    Route::post('/pengaturan/sandi', [SettingsController::class, 'updatePassword'])->name('pengaturan.sandi');
    Route::delete('/pengaturan/akun', [SettingsController::class, 'destroy'])->name('pengaturan.hapus');

    Route::get('/riwayat-login', function () {
        $riwayat = auth()->user()->loginHistories()->latest()->paginate(15);
        return view('riwayat-login', compact('riwayat'));
    })->name('riwayat.login');

        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    });

Route::get('/api/posts/{post}/comments', [CommentController::class, 'index'])->middleware('auth');

Route::get('/pemberitahuan/latest', function () {
    $items = \App\Models\Announcement::latest()
        ->limit(10)
        ->get()
        ->map(fn ($a) => [
            'id' => $a->id,
            'title' => $a->title,
            'message' => $a->message,
            'type' => $a->type,
            'time_ago' => $a->created_at?->diffForHumans(),
        ]);

    return response()->json(['announcements' => $items]);
})->name('pemberitahuan.latest');

Route::post('/cs/tickets', [SupportTicketController::class, 'store'])->name('cs.tickets.store');
Route::get('/cs/tickets/me', [SupportTicketController::class, 'mine'])->middleware('auth')->name('cs.tickets.mine');
Route::get('/cs/chat/{ticket}', [SupportTicketController::class, 'showChat'])->middleware('auth')->name('cs.chat.show');
Route::post('/cs/chat/{ticket}/messages', [SupportTicketController::class, 'sendMessage'])->middleware('auth')->name('cs.chat.send');

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/', function () {
        $totalUsers = \App\Models\User::count();
        $totalHilang = \App\Models\Post::where('jenis', 'kehilangan')->count();
        $totalDitemukan = \App\Models\Post::where('jenis', 'ditemukan')->count();
        $totalComments = \App\Models\Comment::count();
        $recentPosts = \App\Models\Post::with('user')->latest()->limit(8)->get();

        return view('admin.dashboard', compact('totalUsers', 'totalHilang', 'totalDitemukan', 'totalComments', 'recentPosts'));
    })->name('admin.dashboard');

    Route::get('/pengguna', [AdminController::class, 'users'])->name('admin.pengguna');
    Route::delete('/pengguna/{user}', [AdminController::class, 'destroyUser'])->name('admin.pengguna.destroy');

    Route::get('/laporan', [AdminController::class, 'laporan'])->name('admin.laporan');
    Route::patch('/laporan/aduan/{report}', [AdminController::class, 'updateReportStatus'])->name('admin.laporan.aduan.status');
    Route::delete('/laporan/aduan/{report}', [AdminController::class, 'destroyReport'])->name('admin.laporan.aduan.destroy');
    Route::delete('/laporan/post/{post}', [AdminController::class, 'destroyPost'])->name('admin.laporan.post.destroy');

    Route::get('/pemberitahuan', [AdminController::class, 'pemberitahuan'])->name('admin.pemberitahuan');
    Route::post('/pemberitahuan', [AdminController::class, 'storeAnnouncement'])->name('admin.pemberitahuan.store');
    Route::delete('/pemberitahuan/{announcement}', [AdminController::class, 'destroyAnnouncement'])->name('admin.pemberitahuan.destroy');

    Route::get('/cs', [AdminController::class, 'cs'])->name('admin.cs');
    Route::patch('/cs/{ticket}/status', [AdminController::class, 'updateTicketStatus'])->name('admin.cs.status');
    Route::delete('/cs/{ticket}', [AdminController::class, 'destroyTicket'])->name('admin.cs.destroy');
});