<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Tampilkan daftar user (Hanya untuk Admin)
     */
    public function index()
    {
        // Ambil semua user kecuali diri sendiri biar gak kehapus gak sengaja
        $users = User::where('id', '!=', Auth::id())->latest()->get();
        return view('users.index', compact('users'));
    }

    /**
     * Update Role User
     */
    public function updateRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:admin,laboran,user',
        ]);

        $user->update(['role' => $request->role]);

        return redirect()->back()->with('success', "Role {$user->name} berhasil diubah!");
    }

    /**
     * Hapus Akun User
     */
    public function destroy(User $user)
    {
        // Proteksi tambahan: Pastikan tidak menghapus admin lain jika diperlukan
        $user->delete();
        return redirect()->back()->with('success', 'Akun user telah dihapus.');
    }
}