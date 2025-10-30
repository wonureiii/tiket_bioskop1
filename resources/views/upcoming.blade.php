<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upcoming Movie - RuelCine</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0B0C2A] text-gray-200 min-h-screen flex flex-col items-center justify-center relative">

    {{-- Glow merah cinematic --}}
    <div class="absolute inset-0 bg-gradient-to-t from-[#E50914]/20 via-transparent to-[#E50914]/10 blur-3xl"></div>

    {{-- Konten Utama --}}
    <div class="relative z-10 text-center px-6">
        <h1 class="text-4xl font-bold text-[#E50914] drop-shadow-[0_0_12px_rgba(229,9,20,0.7)] mb-4">
            🎬 Film Belum Tayang
        </h1>
        <p class="text-gray-400 text-lg max-w-lg mx-auto leading-relaxed">
            Film <span class="text-[#E50914] font-semibold">{{ ucfirst($film) }}</span> saat ini belum tayang.  
            Jadwal penayangan dan pemesanan kursi akan tersedia segera setelah film dirilis.
        </p>

        {{-- Tombol Kembali --}}
        <a href="{{ url('/') }}" 
           class="inline-block mt-10 bg-[#E50914] text-white px-6 py-3 rounded-lg shadow-lg 
           hover:bg-[#b00610] hover:shadow-[0_0_20px_rgba(229,9,20,0.7)] transition">
            Kembali ke Beranda
        </a>
    </div>

</body>
</html>
