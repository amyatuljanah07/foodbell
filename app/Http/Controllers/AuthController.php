<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'nis_nip' => 'required|string',
            'password' => 'required|string',
        ], [
            'nis_nip.required' => 'NIS/NIP wajib diisi',
            'password.required' => 'Password wajib diisi',
        ]);

        $credentials = [
            'nis_nip' => $request->nis_nip,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials, $request->remember)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Auto-detect dan simpan tipe_user jika belum diset
            if (!$user->tipe_user) {
                $user->tipe_user = $user->detectTipeUser();
                $user->save();
            }

            if ($user->isAdmin() || $user->role === 'admin_inactive') {
                return redirect()->intended('/admin/dashboard')->with('success', 'Selamat datang, Admin!');
            }

            if ($user->isManager()) {
                return redirect()->intended('/manager/dashboard')->with('success', 'Selamat datang, FoodBell Manager!');
            }

            $label = $user->tipe_user === 'guru' ? '👨‍🏫 Guru' : '👨‍🎓 Siswa';
            return redirect()->intended('/user/dashboard')->with('success', 'Selamat datang, ' . $user->name . '! ' . $label);
        }

        return back()->withErrors([
            'nis_nip' => 'NIS/NIP atau password salah.',
        ])->withInput($request->only('nis_nip', 'remember'));
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'nis_nip' => 'required|string|max:50|unique:users,nis_nip',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'name.required' => 'Nama wajib diisi',
            'nis_nip.required' => 'NIS/NIP wajib diisi',
            'nis_nip.unique' => 'NIS/NIP sudah terdaftar',
            'password.required' => 'Password wajib diisi',
            'password.min' => 'Password minimal 6 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
        ]);

        // Deteksi tipe_user dari format NIS/NIP
        $cleanNisNip = preg_replace('/\s+/', '', $request->nis_nip);
        $tipeUser = (preg_match('/^NIP/i', $request->nis_nip) || preg_match('/^\d{18}$/', $cleanNisNip))
            ? 'guru'
            : 'siswa';

        $user = \App\Models\User::create([
            'name' => $request->name,
            'nis_nip' => $request->nis_nip,
            'password' => bcrypt($request->password),
            'role' => 'user',
            'tipe_user' => $tipeUser,
            'saldo' => 0,
        ]);

        Auth::login($user);

        return redirect('/user/dashboard')->with('success', 'Registrasi berhasil! Selamat datang, ' . $user->name . '!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Anda telah logout.');
    }
}
