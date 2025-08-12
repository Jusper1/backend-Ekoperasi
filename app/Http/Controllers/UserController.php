<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return response()->json($users);
    }

    public function show($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        return response()->json($user);
    }

    public function userDetails()
    {
        $user = Auth::user();

        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'no_hp' => $user->no_hp,
            'alamat' => $user->alamat,
            'role' => $user->role,
            'is_profile_complete' => (bool) $user->is_profile_complete,
        ]);
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string',
            'no_hp'  => 'required|string|max:20',
            'alamat' => 'required|string|max:255',
        ]);

        $user->name   = $request->name;
        $user->email  = $request->email;
        $user->no_hp  = $request->no_hp;
        $user->alamat = $request->alamat;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        // Saat profil dilengkapi → tandai sudah lengkap
        $user->is_profile_complete = true;

        $user->save();

        return response()->json([
            'message' => 'Profil berhasil diperbarui',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'no_hp' => $user->no_hp,
                'alamat' => $user->alamat,
                'role' => $user->role,
                'is_profile_complete' => (bool) $user->is_profile_complete,
            ]
        ]);
    }

    public function toggleAccountStatus($id)
{
    $user = User::find($id);

    if (!$user) {
        return response()->json(['success' => false, 'message' => 'User not found'], 404);
    }

    // Balik status aktif/nonaktif
    $user->is_active = !$user->is_active;
    $user->save();

    return response()->json([
        'success' => true,
        'message' => $user->is_active ? 'Akun diaktifkan' : 'Akun dinonaktifkan',
        'user' => $user
    ]);
}

}
