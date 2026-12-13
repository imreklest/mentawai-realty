<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session()->has('admin_id')) {
            return redirect()->route('admin.dashboard');
        }

        $settings = DB::table('settings')
            ->select('site_name')
            ->first();

        return view('login', compact('settings'));
    }

    public function login(Request $request)
    {
        // Cek apakah akun sedang dikunci
        if (session('login_lock', 0) > time()) {
            return back()->with('error', 'Terlalu banyak percobaan. Coba lagi beberapa menit lagi.')->withInput($request->only('username'));
        }

        $username = trim((string) $request->input('username'));
        $password = (string) $request->input('password');

        // Cari admin berdasarkan username
        $admin = DB::table('admins')
            ->select('id', 'username', 'password_hash')
            ->where('username', $username)
            ->first();

        // Tetap lakukan verifikasi password meskipun username tidak ditemukan
        $dummyHash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.';

        $hash = $admin?->password_hash ?? $dummyHash;

        $passwordValid = password_verify($password, $hash);

        if ($passwordValid && $admin) {
            // Regenerasi session setelah login berhasil
            $request->session()->regenerate(true);

            $request->session()->put([
                'admin_id' => (int) $admin->id,
                'admin_name' => $admin->username,
            ]);

            $request->session()->forget([
                'login_fail',
                'login_lock',
            ]);

            return redirect()->route('admin.dashboard');
        }

        // Hitung percobaan login gagal
        $failedAttempts = session('login_fail', 0) + 1;

        if ($failedAttempts >= 5) {
            session()->put('login_lock', time() + 300);
            session()->forget('login_fail');
        } else {
            session()->put('login_fail', $failedAttempts);
        }

        return back()->with('error', 'Username atau password salah.')->withInput($request->only('username'));
    }

    public function logout(Request $request)
    {
        // Hapus session admin
        $request->session()->forget([
            'admin_id',
            'admin_name',
            'login_fail',
            'login_lock',
        ]);

        // Hancurkan session lama
        $request->session()->invalidate();

        // Generate CSRF token baru
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Berhasil keluar dari akun.');
    }
}
