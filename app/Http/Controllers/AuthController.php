<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Models\User;

class AuthController extends Controller
{
    public function showAdminLogin()
    {
        // Jika sudah login, redirect ke dashboard
        if (Auth::check() && Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return view('auth.admin-login');
    }

    public function showPetugasLogin()
    {
        if (Auth::check() && Auth::user()->role === 'petugas') {
            return redirect()->route('petugas.dashboard');
        }
        return view('auth.petugas-login');
    }

    public function showAnggotaLogin()
    {
        if (Auth::check() && Auth::user()->role === 'anggota') {
            return redirect()->route('anggota.dashboard');
        }
        return view('auth.anggota-login');
    }

    public function showAnggotaRegister()
    {
        return view('auth.anggota-register');
    }

    public function loginAdmin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Log attempt
        Log::info('Login attempt for admin: ' . $credentials['email']);

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $user = Auth::user();
            
            Log::info('Login successful for: ' . $user->email . ' with role: ' . $user->role);
            
            // Cek role user
            if ($user->role !== 'admin') {
                Auth::logout();
                Log::warning('Unauthorized role access attempt: ' . $user->role);
                return back()->withErrors(['email' => 'Anda tidak memiliki akses sebagai admin.']);
            }

            $request->session()->regenerate();
            
            Log::info('Redirecting to admin dashboard');
            
            // Langsung redirect tanpa intended
            return redirect()->route('admin.dashboard');
        }

        Log::warning('Login failed for: ' . $credentials['email']);
        return back()->withErrors(['email' => 'Email atau password salah.'])->withInput($request->only('email'));
    }

    public function loginPetugas(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $user = Auth::user();
            
            if ($user->role !== 'petugas') {
                Auth::logout();
                return back()->withErrors(['email' => 'Anda tidak memiliki akses sebagai petugas.']);
            }

            $request->session()->regenerate();
            return redirect()->route('petugas.dashboard');
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->withInput($request->only('email'));
    }

    public function loginAnggota(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $user = Auth::user();
            
            if ($user->role !== 'anggota') {
                Auth::logout();
                return back()->withErrors(['email' => 'Anda tidak memiliki akses sebagai anggota.']);
            }

            $request->session()->regenerate();
            return redirect()->route('anggota.dashboard');
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->withInput($request->only('email'));
    }

    public function registerAnggota(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'role' => 'anggota',
            'membership_date' => now(),
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        
        return redirect()->route('anggota.dashboard')->with('success', 'Pendaftaran berhasil! Selamat datang di BookHive.');
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        $role = $user ? $user->role : null;
        
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirect berdasarkan role
        switch ($role) {
            case 'admin':
                return redirect()->route('admin.login')->with('success', 'Anda telah logout.');
            case 'petugas':
                return redirect()->route('petugas.login')->with('success', 'Anda telah logout.');
            case 'anggota':
                return redirect()->route('anggota.login')->with('success', 'Anda telah logout.');
            default:
                return redirect('/')->with('success', 'Anda telah logout.');
        }
    }
}
