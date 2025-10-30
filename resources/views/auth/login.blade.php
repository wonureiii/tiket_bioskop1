<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - RuelCine</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0B0C2A] flex items-center justify-center min-h-screen relative overflow-hidden">

  <!-- Efek Glow Background -->
  <div class="absolute inset-0">
    <div class="absolute top-0 left-0 w-[400px] h-[400px] bg-[#E50914]/30 rounded-full blur-[120px] animate-pulse-slow"></div>
    <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-[#E50914]/20 rounded-full blur-[140px] animate-pulse-slow"></div>
  </div>

  <!-- Card Login -->
  <div class="relative bg-[#10122E]/90 backdrop-blur-md w-[400px] rounded-xl shadow-[0_0_25px_rgba(229,9,20,0.3)] p-8 border border-[#E50914]/30 z-10">
    <h2 class="text-3xl font-extrabold text-center mb-6 text-[#E50914] drop-shadow-[0_0_10px_rgba(229,9,20,0.8)]">
      SIGN IN
    </h2>

    <!-- ✅ ALERT ERROR LOGIN -->
    @if(session('error'))
      <div class="bg-[#E50914]/20 border border-[#E50914]/50 text-[#ffb3b3] text-sm text-center p-2 rounded mb-4 shadow-[0_0_10px_rgba(229,9,20,0.4)]">
        {{ session('error') }}
      </div>
    @endif

    @if ($errors->any())
      <div class="bg-[#E50914]/20 border border-[#E50914]/50 text-[#ffb3b3] text-sm text-center p-2 rounded mb-4 shadow-[0_0_10px_rgba(229,9,20,0.4)]">
        @foreach ($errors->all() as $error)
          <p>{{ $error }}</p>
        @endforeach
      </div>
    @endif

    <form action="{{ route('login') }}" method="POST" class="space-y-5">
      @csrf

      <!-- Email -->
      <div>
        <label for="email" class="block font-semibold mb-1 text-gray-300">Email</label>
        <input 
          type="email" 
          id="email" 
          name="email" 
          class="w-full bg-[#0B0C2A] border border-[#E50914]/40 rounded-md p-2 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#E50914]" 
          placeholder="Masukkan email" required>
      </div>

      <!-- Password dengan icon mata -->
      <div class="relative">
        <label for="password" class="block font-semibold mb-1 text-gray-300">Password</label>
        <input 
          type="password" 
          id="password" 
          name="password" 
          class="w-full bg-[#0B0C2A] border border-[#E50914]/40 rounded-md p-2 pr-10 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#E50914]" 
          placeholder="Masukkan password" required>

        <!-- Icon Mata -->
        <button type="button" 
                id="togglePassword"
                class="absolute right-3 top-[36px] text-gray-400 hover:text-[#E50914] transition">
          👁️
        </button>
      </div>

      <!-- Tombol Login -->
      <button 
        type="submit" 
        class="w-full bg-[#E50914] hover:bg-[#b0060f] text-white py-2 rounded-md font-bold transition shadow-[0_0_20px_rgba(229,9,20,0.5)] hover:shadow-[0_0_30px_rgba(229,9,20,0.8)]">
        LOGIN
      </button>
    </form>

    <p class="text-sm text-center mt-6 text-gray-400">
      Belum punya akun?
      <a href="{{ route('register') }}" class="text-[#E50914] font-semibold hover:underline">Buat akun</a>
    </p>
  </div>

  <style>
  @keyframes pulse-slow {
    0%, 100% { opacity: 0.6; transform: scale(1); }
    50% { opacity: 1; transform: scale(1.1); }
  }
  .animate-pulse-slow { animation: pulse-slow 5s ease-in-out infinite; }
  </style>

  <!-- Script buat show/hide password -->
  <script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordField = document.getElementById('password');

    togglePassword.addEventListener('click', () => {
      const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
      passwordField.setAttribute('type', type);
      togglePassword.textContent = type === 'password' ? '👁️' : '🙈';
    });
  </script>

</body>
</html>
