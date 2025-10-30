<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Film;
use App\Models\Studio;
use App\Models\Jadwal;
use App\Models\Kursi;
use App\Models\Transaksi; 
use Carbon\Carbon;
use Midtrans\Config;
use Midtrans\Snap;


class UserController extends Controller
{
    // 🧩 REGISTER
    public function showRegister() {
        return view('auth.register');
    }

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

    // 🧩 LOGIN
    public function showLoginForm() {
        return view('auth.login');
    }

    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $role = Auth::user()->role;

            if (in_array($role, ['admin', 'kasir', 'owner'])) {
                return redirect('/dashboard')->with('role', $role);
            }

            return redirect('/home')->with('role', 'user');
        }

        return back()->withErrors(['email' => 'Email atau password salah']);
    }

    // 🧩 LOGOUT
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }

    // 🧩 PROFIL
    public function profil() {
        $user = Auth::user();
        return view('profil', compact('user'));
    }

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

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    // 🧩 HOME PAGE
    public function home() {
        $nowPlaying = Film::where('status', 'playing')->take(8)->get();
        $upcoming   = Film::where('status', 'coming_soon')->take(8)->get();
        return view('home', compact('nowPlaying', 'upcoming'));
    }

    // 🧩 DETAIL FILM + JADWAL
    public function detail($film_id) {
        $film = Film::findOrFail($film_id);

        $jadwals = Jadwal::where('film_id', $film_id)
            ->with('studio')
            ->whereDate('tanggal', '>=', now()->toDateString())
            ->orderBy('tanggal', 'asc')
            ->orderBy('jam_tayang', 'asc')
            ->get();

        $jadwalPerTanggal = $jadwals->groupBy('tanggal');

        return view('detail', compact('film', 'jadwals', 'jadwalPerTanggal'));
    }

    // 🧩 HALAMAN KURSI
    public function kursi(Request $request) {
        $film_id   = $request->query('film_id');
        $studio_id = $request->query('studio_id');
        $jadwal_id = $request->query('jadwal_id');

        if (!$film_id || !$studio_id || !$jadwal_id) {
            return redirect()->back()->with('error', 'Data tidak lengkap untuk memilih kursi.');
        }

        $film   = Film::find($film_id);
        $studio = Studio::find($studio_id);
        $jadwal = Jadwal::find($jadwal_id);

        if (!$film || !$studio || !$jadwal) {
            return redirect()->back()->with('error', 'Data tidak ditemukan.');
        }

        $kursis = Kursi::where('studio_id', $studio_id)->get();

        $tanggal = Carbon::parse($jadwal->tanggal);
        $dayOfWeek = $tanggal->dayOfWeek;
        $jenis_hari = ($dayOfWeek === 0 || $dayOfWeek === 6) ? 'weekend' : 'weekday';

        if (class_exists(\App\Models\Libur::class)) {
            if (\App\Models\Libur::whereDate('tanggal', $tanggal->toDateString())->exists()) {
                $jenis_hari = 'holiday';
            }
        }

        $harga = \App\Models\Harga::where('jenis_hari', $jenis_hari)->first()
               ?? \App\Models\Harga::where('jenis_hari', 'weekday')->first();

        return view('kursi', compact('film', 'studio', 'jadwal', 'kursis', 'harga'));
    }

    // 🧩 KONFIRMASI PEMBAYARAN
    public function konfirmasiPembayaran(Request $request)
    {
        $request->validate([
            'jadwal_id' => 'required|exists:jadwals,id',
            'total_harga' => 'required|numeric|min:0',
        ]);

        $jadwal = Jadwal::with('film', 'studio')->findOrFail($request->jadwal_id);
        $user = Auth::user();
        $total = $request->total_harga;

        return view('konfirmasi', compact('jadwal', 'user', 'total'));
    }

public function transaksi(Request $request)
{
    $user = Auth::user();

    // ✅ Konfigurasi Midtrans
    \Midtrans\Config::$serverKey = config('midtrans.serverKey');
    \Midtrans\Config::$isProduction = config('midtrans.isProduction');
    \Midtrans\Config::$isSanitized = config('midtrans.isSanitized');
    \Midtrans\Config::$is3ds = config('midtrans.is3ds');

    // ✅ Simpan transaksi ke database
    $transaksi = Transaksi::create([
        'user_id' => $user->id,
        'jadwal_id' => $request->jadwal_id,
        'kursi' => $request->kursi, // sudah berupa string "A1,A2" dari JS
        'total_harga' => (int) $request->total_harga,
        'status' => 'pending',
    ]);

    $params = [
        'transaction_details' => [
            'order_id' => 'ORDER-' . $transaksi->id . '-' . time(), // unik
            'gross_amount' => (int) $request->total_harga,
        ],
        'customer_details' => [
            'first_name' => $user->name ?? 'Guest',
            'email' => $user->email ?? 'guest@example.com',
            'phone' => $user->no_hp ?? '08123456789',
        ],
    ];

    try {
        $snapToken = \Midtrans\Snap::getSnapToken($params);

        // ✅ Return JSON agar cocok dengan frontend fetch()
        return response()->json([
            'snap_token' => $snapToken,
            'transaksi_id' => $transaksi->id,
        ]);

    } catch (\Exception $e) {
        \Log::error('Midtrans Error: ' . $e->getMessage());
        return response()->json([
            'error' => 'Midtrans gagal diakses: ' . $e->getMessage()
        ], 500);
    }
}
}