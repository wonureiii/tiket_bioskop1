<?php

namespace App\Http\Controllers;

use App\Models\Film;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\Kursi;

class AuthController extends Controller
{
    // 🧩 Tampilkan form register
    public function showRegister() {
        return view('auth.register');
    }

    // 🧩 Proses register
    public function register(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'no_tel' => 'nullable|string|max:20',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'no_tel' => $request->no_tel,
        ]);

        return redirect()->route('login')->with('success', 'Akun berhasil dibuat!');
    }

    // 🧩 Tampilkan form login
    public function showLoginForm() {
        return view('auth.login');
    }

    // 🧩 Proses login
    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $role = Auth::user()->role;
            if ($role == 'admin') return redirect('/dashboard')->with('role', 'admin');
            if ($role == 'kasir') return redirect('/dashboard')->with('role', 'kasir');
            if ($role == 'owner') return redirect('/dashboard')->with('role', 'owner');
            return redirect('/home')->with('role', 'user');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah',
        ]);
    }

    // 🧩 Logout
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }

    // 🧩 Halaman Profil
    public function profil() {
        $user = Auth::user();
        return view('profil', compact('user'));
    }

    // 🧩 Update profil (tanpa foto)
    public function update(Request $request) {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'no_tel' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:6',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->no_tel = $request->no_tel;

        if (!empty($request->password)) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
    }

    // 🧩 Halaman Home
    public function home() {
        $nowPlaying = Film::where('status', 'playing')->take(8)->get();
        $upcoming = Film::where('status', 'coming_soon')->take(8)->get();

        return view('home', compact('nowPlaying', 'upcoming'));
    }

    public function detail($film_id)
    {
        $film = \App\Models\Film::findOrFail($film_id);

        // Ambil semua jadwal film ini beserta relasi studio-nya
        $jadwals = \App\Models\Jadwal::where('film_id', $film_id)
                    ->with('studio')
                    ->orderBy('jam', 'asc')
                    ->get();

        return view('detail-film', compact('film', 'jadwals'));
    }


    public function kursi($film_id, $studio_id, $jadwal_id)
        {
            $film = \App\Models\Film::findOrFail($film_id);
            $studio = \App\Models\Studio::findOrFail($studio_id);
            $jadwal = \App\Models\Jadwal::findOrFail($jadwal_id);

            $kursis = \App\Models\Kursi::where('studio_id', $studio_id)->get();

            return redirect()->route('kursi', [
                'film_id' => $film->id,
                'studio_id' => $studio->id,
                'jadwal_id' => $jadwal->id,
            ]);
        }

        

}