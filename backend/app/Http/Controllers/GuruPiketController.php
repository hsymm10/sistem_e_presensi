<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class GuruPiketController extends Controller
{
    public function index()
    {
        return response()->json(['message' => 'Guru Piket Controller Index']);
    }
         public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');
        
        $user = \App\Models\User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return response()->json(['message' => 'Email atau password salah'], 400);
        }

        $roles = is_array($user->roles) ? $user->roles : json_decode($user->roles, true) ?? [];
        
        if (!in_array('guru_piket', $roles)) {
            $roleNames = [];
            if (in_array('walas', $roles)) $roleNames[] = 'Wali Kelas';
            if (in_array('guru', $roles)) $roleNames[] = 'Guru Mapel';
            if (in_array('operator', $roles)) $roleNames[] = 'Operator';
            
            $suggestion = count($roleNames) > 0 
                ? "Anda seharusnya login di halaman " . implode(" atau ", $roleNames) . "."
                : "Akun ini tidak memiliki akses.";
                
            return response()->json(['message' => "Akses ditolak. " . $suggestion], 403);
        }

        // Bisa tambahkan token API kalau pakai Laravel Sanctum, misal:
        $token = $user->createToken('guru-piket-token')->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil',
            'user' => $user,
            'token' => $token,
        ]);
    }
}
