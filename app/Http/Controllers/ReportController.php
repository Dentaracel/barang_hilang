<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'target_type' => ['required', 'in:post,comment'],
            'target_id' => ['required', 'integer', 'min:1'],
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        Report::create([
            'user_id' => $request->user()->id,
            'target_type' => $data['target_type'],
            'target_id' => $data['target_id'],
            'reason' => $data['reason'] ?: 'Dilaporkan oleh pengguna',
            'status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Aduan berhasil dikirim ke admin.',
        ]);
    }
}
