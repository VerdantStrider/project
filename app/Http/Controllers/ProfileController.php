<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    /**
     * Tampilkan halaman profile user
     */
    public function index()
    {
        $user = Auth::user();
        return view('/profile', compact('user'));
    }

    /**
     * Tampilkan halaman edit profile
     */
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    /**
     * Update profile user
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        // Validasi input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        // Update nama dan email
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->save();

        return redirect('/profile')->with('success', 'Profile berhasil diupdate!');
    }

    /**
     * Hapus akun user (opsional)
     */
    public function destroy(Request $request)
    {
        $user = Auth::user();

        // Validasi password sebelum hapus
        $request->validate([
            'password' => 'required|current_password',
        ]);

        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Akun berhasil dihapus!');
    }
}