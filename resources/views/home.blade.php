<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Home - RuelCine</title>

  <!-- ✅ Tailwind -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- ✅ Animasi -->
  <style>
    @keyframes slideIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .slide-in { animation: slideIn 1s ease-out; }
  </style>
</head>

<body class="bg-[#0B0C2A] text-white flex flex-col min-h-screen overflow-x-hidden">

  {{-- ✅ Navbar --}}
  @include('layout.navbar')

  <!-- ✅ HERO BANNER -->
  <section class="relative w-full flex justify-center mt-4 md:mt-8">
    <div class="relative w-full max-w-6xl rounded-2xl overflow-hidden shadow-2xl group">
      <img 
        src="{{ asset('/img/horror.jpg') }}" 
        alt="Featured Movie"
        class="w-full h-64 sm:h-80 md:h-[480px] object-cover transform group-hover:scale-105 transition-transform duration-700" />
      <div class="absolute inset-0 bg-black/30 group-hover:bg-black/50 transition-all duration-500"></div>
      <div class="absolute bottom-6 left-6 md:left-10 z-10">
        <h1 class="text-2xl md:text-4xl font-extrabold text-white drop-shadow-lg">Welcome to <span class="text-[#E50914]">RuelCine</span></h1>
        <p class="text-gray-300 mt-2 text-sm md:text-base">Experience the best cinema in town 🍿</p>
      </div>
    </div>
  </section>

  <!-- ✅ NOW PLAYING -->
  <section class="bg-[#1F1F3A] py-16 px-6 md:px-10 flex-1 mt-12 rounded-t-[2rem] shadow-inner">
    <div class="max-w-7xl mx-auto">
      <div class="text-center mb-10 slide-in">
        <h2 class="text-3xl font-bold text-[#E50914] mb-2">NOW PLAYING</h2>
        <p class="text-gray-400 text-sm">Watch the latest movies in theaters</p>
      </div>

      <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-8">
        @foreach ($nowPlaying as $film)
        <a href="{{ url('/detail/'.$film->id) }}" class="group block w-full hover:-translate-y-1 transition-transform duration-300">
          <div class="bg-[#0E0E0E] rounded-xl shadow-xl overflow-hidden relative hover:shadow-[#E50914]/40 transition-all duration-300">
            <div class="absolute top-3 right-3 bg-[#E50914] text-white text-xs font-bold px-3 py-1 rounded-full z-10 shadow-md">NOW</div>
            <img src="{{ asset($film->poster) }}" alt="{{ $film->judul }}" class="w-full h-[360px] object-cover" />
            <div class="p-4 text-center">
              <h3 class="font-bold text-base text-white group-hover:text-[#E50914] transition">{{ strtoupper($film->judul) }}</h3>
              <p class="text-gray-400 text-xs mt-2">{{ $film->genre }}</p>
              <p class="text-gray-500 text-xs mt-1">⏱ {{ $film->durasi }} MIN</p>
              <div class="bg-[#E50914] h-[3px] w-10 mx-auto mt-3 rounded-full"></div>
            </div>
          </div>
        </a>
        @endforeach
      </div>
    </div>
  </section>

  <!-- ✅ UPCOMING -->
  <section class="bg-[#0B0C2A] py-16 px-6 md:px-10">
    <div class="max-w-7xl mx-auto">
      <div class="text-center mb-10 slide-in">
        <h2 class="text-3xl font-bold text-[#E50914] mb-2">UPCOMING</h2>
        <p class="text-gray-400 text-sm">Movies coming to theaters soon</p>
      </div>

      <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-8">
        @foreach ($upcoming as $film)
        <a href="{{ route('detail', $film->id) }}" class="group block w-full hover:-translate-y-1 transition-transform duration-300">
          <div class="bg-[#0E0E0E] rounded-xl shadow-xl overflow-hidden relative hover:shadow-[#E50914]/40 transition-all duration-300">
            <div class="absolute top-3 right-3 bg-[#E50914] text-white text-xs font-bold px-3 py-1 rounded-full z-10 shadow-md">SOON</div>
            <img src="{{ asset($film->poster) }}" alt="{{ $film->judul }}" class="w-full h-[360px] object-cover" />
            <div class="p-4 text-center">
              <p class="text-xs text-[#E50914] font-bold mb-1">📅 {{ \Carbon\Carbon::parse($film->tanggal_mulai)->format('d M Y') }}</p>
              <h3 class="font-bold text-base text-white group-hover:text-[#E50914] transition">{{ strtoupper($film->judul) }}</h3>
              <p class="text-gray-400 text-xs mt-2">{{ $film->genre }}</p>
              <p class="text-gray-500 text-xs mt-1">⏱ {{ $film->durasi }} MIN</p>
              <div class="bg-[#E50914] h-[3px] w-10 mx-auto mt-3 rounded-full"></div>
            </div>
          </div>
        </a>
        @endforeach
      </div>
    </div>
  </section>

  {{-- ✅ Footer --}}
  @include('layout.footer')

</body>
</html>
