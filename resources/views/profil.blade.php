<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil - RuelCine</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    .neon-glow {
      text-shadow: 0 0 10px #E50914, 0 0 20px #E50914;
    }
  </style>
</head>
<body class="min-h-screen bg-[#0B0C2A] text-gray-300 flex flex-col items-center justify-center px-6 py-10">

  <div class="bg-[#101234] border border-[#E50914]/50 rounded-2xl shadow-[0_0_20px_rgba(229,9,20,0.3)] p-6 w-full max-w-sm relative overflow-hidden">
    <div class="absolute inset-0 bg-[#E50914]/10 blur-3xl opacity-20"></div>

    <div class="relative z-10 text-center">
      @if(session('success'))
        <div class="bg-green-600 text-white p-2 rounded mb-4">{{ session('success') }}</div>
      @endif
      @if($errors->any())
        <div class="bg-red-600 text-white p-2 rounded mb-4">
          @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
          @endforeach
        </div>
      @endif

      <h2 class="text-2xl font-semibold text-white mb-1 neon-glow" id="displayName">{{ $user->name }}</h2>
      <p class="text-xs text-gray-400 mb-6">Member RuelCine</p>

      <form action="{{ route('profil.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="space-y-4 text-left">
          <!-- Nama -->
          <div>
            <label class="block text-xs text-gray-400 mb-1">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" 
                   class="w-full bg-[#0B0C2A] border border-[#E50914]/60 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#E50914] text-gray-200 transition-all">
          </div>

          <!-- Email -->
          <div>
            <label class="block text-xs text-gray-400 mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" 
                   class="w-full bg-[#0B0C2A] border border-[#E50914]/60 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#E50914] text-gray-200 transition-all">
          </div>

          <!-- Nomor HP -->
          <div>
            <label class="block text-xs text-gray-400 mb-1">Nomor HP</label>
            <input type="text" name="no_tel" value="{{ old('no_tel', $user->no_tel) }}" 
                   class="w-full bg-[#0B0C2A] border border-[#E50914]/60 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#E50914] text-gray-200 transition-all">
          </div>

          <!-- Password Lama -->
          <div>
            <label class="block text-xs text-gray-400 mb-1">Password Lama</label>
            <input type="password" name="current_password" placeholder="Masukkan password lama Anda" 
                   class="w-full bg-[#0B0C2A] border border-[#E50914]/60 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#E50914] text-gray-200 transition-all">
          </div>

          <!-- Password Baru -->
          <div>
            <label class="block text-xs text-gray-400 mb-1">Password Baru</label>
            <input type="password" name="password" placeholder="Kosongkan jika tidak ganti" 
                   class="w-full bg-[#0B0C2A] border border-[#E50914]/60 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#E50914] text-gray-200 transition-all">
          </div>
        </div>

        <button type="submit" 
                class="mt-6 w-full bg-[#E50914] hover:bg-[#b10810] text-white font-semibold px-6 py-2 text-sm rounded-lg transition duration-300 shadow-[0_0_15px_rgba(229,9,20,0.6)] hover:shadow-[0_0_25px_rgba(229,9,20,0.8)]">
          Simpan Perubahan
        </button>
      </form>
    </div>
  </div>

  <script>
    const nameInput = document.querySelector('input[name="name"]');
    nameInput.addEventListener('input', e => {
      document.getElementById('displayName').textContent = e.target.value || 'Nama Belum Diisi';
    });
  </script>

</body>
</html>
