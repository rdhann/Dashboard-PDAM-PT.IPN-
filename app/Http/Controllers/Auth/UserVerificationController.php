<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserVerificationController extends Controller
{
    // Pastikan hanya admin yang bisa akses
    public function __construct()
    {
        $this->middleware(['auth', 'isAdmin']);
    }

    // Tampilkan daftar user yang belum diverifikasi
    public function index()
    {
        $pendingUsers = User::where('role', 'user')
                            ->where('status', 'pending')
                            ->get();

        $approvedUsers = User::where('role', 'user')
                             ->where('status', 'approved')
                             ->get();

        return view('admin.verify-users', compact('pendingUsers', 'approvedUsers'));
    }

    // Setujui user
    public function approve($id)
    {
        $user = User::findOrFail($id);
        $user->status = 'approved';
        $user->save();

        return redirect()->back()->with('success', 'User berhasil disetujui!');
    }

    // Tolak user
    public function reject($id)
    {
        $user = User::findOrFail($id);
        $user->status = 'rejected';
        $user->save();

        return redirect()->back()->with('success', 'User berhasil ditolak.');
    }
}
