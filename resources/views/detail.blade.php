<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ isset($film) ? $film->judul . ' - RuelCine' : 'Film Tidak Ditemukan' }}</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body { font-family: 'Inter', sans-serif; }
    .glow { box-shadow: 0 0 25px rgba(229, 9, 20, 0.4); }
    .coming-glow {
      animation: pulse 2s infinite;
    }
    @keyframes pulse {
      0%, 100% { color: #E50914; text-shadow: 0 0 10px #E50914; }
      50% { color: #ff4b5c; text-shadow: 0 0 20px #ff4b5c; }
    }
  </style>
</head>

<body class="bg-[#0B0C2A] text-white">
  @include('layout.navbar')

  <section class="max-w-6xl mx-auto py-16 px-6">
    @if(isset($film))
      <div class="flex flex-col md:flex-row gap-10 bg-[#11122e]/70 rounded-2xl p-10 shadow-lg border border-[#E50914]/10 backdrop-blur-md">

        <!-- Poster -->
        <div class="relative w-full md:w-1/3">
          <img src="{{ asset($film->poster) }}" 
               alt="{{ $film->judul }}" 
               class="w-full h-[500px] md:h-[550px] object-cover rounded-xl border border-[#E50914]/30 hover:scale-[1.03] transition-transform duration-300 {{ $film->status === 'coming_soon' ? 'glow' : '' }}">

          @if ($film->status === 'coming_soon')
            <div class="absolute inset-0 bg-black/60 rounded-xl flex items-center justify-center">
              <span class="text-[#E50914] font-medium uppercase tracking-wider bg-black/70 px-5 py-2 rounded-md border border-[#E50914]/40 text-sm md:text-base">
                Coming Soon
              </span>
            </div>
          @endif
        </div>

        <!-- Detail Film -->
        <div class="flex-1 flex flex-col justify-between space-y-6">
          <div>
            <h1 class="text-4xl md:text-5xl font-bold mb-2">{{ $film->judul }}</h1>
            <p class="text-[#E50914] uppercase text-xs md:text-sm font-medium tracking-widest mb-6">{{ $film->status }}</p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-2 text-sm md:text-base text-gray-300">
              <p><span class="text-white font-semibold">Genre:</span> {{ $film->genre }}</p>
              <p><span class="text-white font-semibold">Durasi:</span> {{ $film->durasi }} menit</p>
              <p><span class="text-white font-semibold">Rating:</span> {{ $film->rating_usia }}</p>

              {{-- ✅ Ambil semua studio dari jadwal --}}
              <p>
                <span class="text-white font-semibold">Studio:</span>
                @php
                  $studios = $jadwals->pluck('studio.nama')->unique()->filter();
                @endphp
                @if($studios->isNotEmpty())
                  @foreach($studios as $studio)
                    <span class="bg-[#E50914]/20 text-[#E50914] px-2 py-1 rounded-md text-xs font-medium mr-1">{{ $studio }}</span>
                  @endforeach
                @else
                  <span class="text-gray-400">-</span>
                @endif
              </p>
            </div>

            <div class="mt-6 text-gray-300 text-sm md:text-base leading-relaxed">
              <p>{{ $film->deskripsi }}</p>
              <p class="mt-3 text-gray-400 text-sm md:text-base border-l-2 border-[#E50914] pl-4">
                Film ini menampilkan perpaduan sinematografi yang kuat, alur cerita yang emosional, dan karakter yang berkesan.  
                Setiap adegan dirancang untuk memberikan pengalaman menonton yang mendalam dan autentik.
              </p>
            </div>
          </div>

          {{-- Jadwal tayang --}}
          <div class="bg-[#0E0E0E]/60 rounded-xl p-5 mt-4 border border-[#E50914]/20 shadow-sm">
            <h2 class="text-base md:text-lg font-semibold mb-4">Jadwal Tayang</h2>

            @if ($film->status === 'playing')
              <div class="flex flex-col md:flex-row md:items-center gap-3 mb-5">
                <label for="showDate" class="text-sm md:text-base font-medium">Tanggal:</label>
                <input 
                  type="date" 
                  id="showDate" 
                  name="showDate"
                  min="{{ now()->format('Y-m-d') }}"
                  value="{{ now()->format('Y-m-d') }}"
                  class="bg-transparent border border-[#E50914]/40 text-white rounded-md px-3 py-2 text-sm md:text-base focus:outline-none focus:ring-1 focus:ring-[#E50914] w-full md:w-auto transition">
              </div>

              <div class="flex flex-wrap gap-2" id="jadwalContainer"></div>

              <div id="allJadwals" class="hidden">
                @foreach ($jadwals as $jadwal)
                  <button 
                    class="jadwal-btn"
                    data-tanggal="{{ $jadwal->tanggal }}"
                    data-jam="{{ $jadwal->jam_tayang }}"
                    data-id="{{ $jadwal->id }}"
                    data-studio="{{ $jadwal->studio_id }}">
                    {{ \Carbon\Carbon::parse($jadwal->jam_tayang)->format('H:i') }}
                  </button>
                @endforeach
              </div>
            @elseif ($film->status === 'coming_soon')
              <p class="text-gray-400 text-sm md:text-base italic coming-glow">
                🎬 Film ini belum tayang — Coming Soon!
              </p>
            @endif
          </div>
        </div>
      </div>
    @else
      <div class="text-center py-24">
        <h2 class="text-2xl md:text-3xl font-semibold text-[#E50914]">Film tidak ditemukan</h2>
      </div>
    @endif
  </section>

  @if (isset($film) && $film->status === 'playing')
  <script>
    const inputDate = document.getElementById('showDate');
    const container = document.getElementById('jadwalContainer');
    const buttons = document.querySelectorAll('.jadwal-btn');

    function renderJadwalForDate(date) {
      container.innerHTML = '';
      let found = false;

      buttons.forEach(btn => {
        if (btn.dataset.tanggal === date) {
          found = true;
          const a = document.createElement('a');
          a.href = `/kursi?film_id={{ $film->id }}&studio_id=${btn.dataset.studio}&jadwal_id=${btn.dataset.id}`;
          a.className = 'bg-[#E50914] hover:bg-[#b00610] text-white font-medium px-3 py-1.5 rounded-md text-xs md:text-sm transition-all hover:scale-105';
          a.textContent = btn.dataset.jam.slice(0,5) + ' WIB';
          container.appendChild(a);
        }
      });

      if (!found) {
        container.innerHTML = '<p class="text-gray-400 text-sm md:text-base italic">Belum ada jadwal tayang untuk tanggal ini.</p>';
      }
    }

    renderJadwalForDate(inputDate.value);

    inputDate.addEventListener('change', (e) => {
      renderJadwalForDate(e.target.value);
    });
  </script>
  @endif
</body>
</html>
