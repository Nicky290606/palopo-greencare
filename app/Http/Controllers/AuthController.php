<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Memproses login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Periksa kredensial sekaligus status akun
        // sebelum Laravel memicu event Login.
        $berhasil = Auth::attemptWhen(
            $credentials,
            function (User $user) {
                return $user->role !== 'masyarakat'
                    || $user->status_akun === 'terverifikasi';
            },
            $request->boolean('remember')
        );

        if (!$berhasil) {
            // Periksa apakah password benar agar pesan
            // status akun hanya diberikan kepada pemilik akun.
            $user = User::where('email', $credentials['email'])->first();

            if (
                $user &&
                Hash::check($credentials['password'], $user->password) &&
                $user->role === 'masyarakat' &&
                $user->status_akun !== 'terverifikasi'
            ) {
                $pesan = $user->status_akun === 'ditolak'
                    ? 'Maaf, akun Anda ditolak oleh administrator. Silakan hubungi administrator untuk informasi lebih lanjut.'
                    : 'Akun Anda belum diverifikasi oleh administrator. Silakan tunggu proses verifikasi.';

                throw ValidationException::withMessages([
                    'email' => $pesan,
                ]);
            }

            throw ValidationException::withMessages([
                'email' => 'Email atau password yang dimasukkan salah.',
            ]);
        }

        $user = Auth::user();

        // Regenerasi session setelah login berhasil
        $request->session()->regenerate();

        $redirectRoute = match ($user->role) {
            'admin' => 'admin.dashboard',
            'petugas' => 'petugas.dashboard',
            'masyarakat' => 'masyarakat.dashboard',
            default => 'dashboard',
        };

        return redirect()->route($redirectRoute)
            ->with('success', 'Berhasil masuk. Selamat datang di Palopo GreenCare.');
    }

    // Menampilkan halaman registrasi
    public function showRegister()
    {
        return view('auth.register');
    }

    // Memproses registrasi masyarakat
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'name.min' => 'Nama minimal 3 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'masyarakat',
            'status_akun' => 'belum_diverifikasi',
        ]);

        return redirect()->route('login')
            ->with(
                'success',
                'Registrasi berhasil. Akun Anda sedang menunggu verifikasi administrator sebelum dapat digunakan untuk login.'
            );
    }

    // Memproses logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda berhasil keluar dari akun.');
    }
}
