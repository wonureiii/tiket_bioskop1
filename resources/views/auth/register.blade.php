<!-- resources/views/auth/register.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - RuelCine</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="flex justify-center items-center min-h-screen bg-[#0B0C2A] relative overflow-hidden">

  <!-- Efek glow background -->
  <div class="absolute inset-0">
    <div class="absolute top-0 left-0 w-[400px] h-[400px] bg-[#E50914]/30 rounded-full blur-[120px] animate-pulse-slow"></div>
    <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-[#E50914]/20 rounded-full blur-[140px] animate-pulse-slow"></div>
  </div>

  <!-- Card Register -->
  <div class="relative w-[360px] bg-[#10122E]/80 backdrop-blur-xl rounded-2xl shadow-[0_0_25px_rgba(229,9,20,0.4)] p-7 border border-[#E50914]/30">
    <h2 class="text-3xl font-extrabold text-center mb-6 text-[#E50914] drop-shadow-[0_0_10px_rgba(229,9,20,0.8)]">
      SIGN UP
    </h2>

    <form action="{{ route('register') }}" method="POST" class="space-y-4 text-sm">
      @csrf
      <!-- Nama -->
      <div>
        <label class="block text-gray-300 font-semibold mb-1">Nama</label>
        <input type="text" name="name" placeholder="Masukkan nama" required
          class="w-full px-3 py-2 bg-[#0B0C2A] text-white border border-[#E50914]/40 rounded-md focus:outline-none focus:ring-2 focus:ring-[#E50914] placeholder-gray-500">
      </div>

      <!-- Nomor HP -->
      <div>
        <label class="block text-gray-300 font-semibold mb-1">Nomor HP</label>
        <input type="tel" name="no_tel" placeholder="Masukkan nomor HP" pattern="[0-9]{10,13}" title="Masukkan nomor HP yang valid (10-13 angka)"
          class="w-full px-3 py-2 bg-[#0B0C2A] text-white border border-[#E50914]/40 rounded-md focus:outline-none focus:ring-2 focus:ring-[#E50914] placeholder-gray-500">
      </div>

      <!-- Email -->
      <div>
        <label class="block text-gray-300 font-semibold mb-1">Email</label>
        <input type="email" name="email" placeholder="Masukkan email" required
          class="w-full px-3 py-2 bg-[#0B0C2A] text-white border border-[#E50914]/40 rounded-md focus:outline-none focus:ring-2 focus:ring-[#E50914] placeholder-gray-500">
      </div>

      <!-- Password -->
      <div>
        <label class="block text-gray-300 font-semibold mb-1">Password</label>
        <input type="password" name="password" placeholder="Masukkan password" required
          class="w-full px-3 py-2 bg-[#0B0C2A] text-white border border-[#E50914]/40 rounded-md focus:outline-none focus:ring-2 focus:ring-[#E50914] placeholder-gray-500">
      </div>

      <!-- Konfirmasi Password -->
      <div>
        <label class="block text-gray-300 font-semibold mb-1">Konfirmasi Password</label>
        <input type="password" name="password_confirmation" placeholder="Ulangi password" required
          class="w-full px-3 py-2 bg-[#0B0C2A] text-white border border-[#E50914]/40 rounded-md focus:outline-none focus:ring-2 focus:ring-[#E50914] placeholder-gray-500">
      </div>
      <!-- Tombol Register -->
      <button type="submit"
        class="w-full bg-[#E50914] text-white py-2 rounded-md font-semibold hover:bg-[#b00710] transition shadow-[0_0_15px_rgba(229,9,20,0.6)]">
        Register
      </button>
    </form>

    <!-- Link ke Login -->
    <p class="mt-5 text-xs text-center text-gray-400">
      Sudah punya akun?
      <a href="{{ route('login') }}" class="text-[#E50914] font-semibold hover:underline">Masuk</a>
    </p>
  </div>

  <style>
    @keyframes pulse-slow {
      0%, 100% { opacity: 0.5; transform: scale(1); }
      50% { opacity: 1; transform: scale(1.1); }
    }
    .animate-pulse-slow {
      animation: pulse-slow 6s ease-in-out infinite;
    }
  </style>

</body>
</html>
