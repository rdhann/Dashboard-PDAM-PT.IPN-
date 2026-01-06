<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class VerifyUserController extends Controller
{
    // Menampilkan daftar user yang belum diverifikasi
    public function index()
    {
        $users = User::where('role', 'user')->get();
        return view('verify-users', compact('users'));
    }

    // Admin menyetujui user
    public function approve($id)
    {
        $user = User::findOrFail($id);
        $user->update(['verified' => true]);
        return back()->with('success', 'User disetujui.');
    }

    // Admin menolak user
    public function reject($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return back()->with('error', 'User ditolak dan dihapus.');
    }
}
