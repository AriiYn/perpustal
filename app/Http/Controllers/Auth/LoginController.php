<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\ActivityLog;
use Carbon\Carbon;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // Log login hanya jika terakhir login berbeda
            if ($user->terakhir_login !== Carbon::now('Asia/Jakarta')->format('Y-m-d H:i:s')) {
                ActivityLog::create([
                    'user_id' => $user->id,
                    'action' => 'login',
                    'description' => 'User logged in successfully.',
                ]);
            }

            // Perbarui 'terakhir_login' hanya jika role 'customer' dengan waktu lokal
            if ($user->role === 'customer') {
                $user->update([
                    'terakhir_login' => Carbon::now('Asia/Jakarta')->format('Y-m-d H:i:s'), // Format DATETIME yang benar
                ]);
            }

            // Perbarui 'terakhir_login' hanya jika role 'admin' dengan waktu lokal
            if ($user->role === 'admin') {
                $user->update([
                    'terakhir_login' => Carbon::now('Asia/Jakarta')->format('Y-m-d H:i:s'), // Format DATETIME yang benar
                ]);
            }

            // Redirect berdasarkan peran
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            } elseif ($user->role === 'customer') {
                return redirect()->route('customer.dashboard');
            }

            Auth::logout();
            return redirect()->route('login')->withErrors(['role' => 'Peran pengguna tidak dikenali.']);
        }

        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ]);
    }

    public function logout(Request $request)
    {
        $user = Auth::user();

        // Log logout hanya jika pengguna aktif dan belum tercatat logout sebelumnya
        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'logout',
            'description' => 'User logged out.',
        ]);

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
