<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Footer - RuelCine</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      background-color: #0B0C2A;
    }
  </style>
</head>
<body class="text-white flex flex-col min-h-screen justify-end">

  <!-- ✅ Footer -->
  <footer class="relative bg-gradient-to-r from-[#090A1F] via-[#0B0C2A] to-[#090A1F] text-white py-6 border-t border-[#E50914]/50 shadow-[0_-4px_15px_rgba(229,9,20,0.25)]">
    <!-- Glow bawah -->
    <div class="absolute inset-x-0 bottom-0 h-1 bg-gradient-to-r from-transparent via-[#E50914] to-transparent blur-sm opacity-70"></div>

    <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center px-6 space-y-4 md:space-y-0 relative z-10">
      <!-- Copyright -->
      <p class="text-sm text-gray-400 text-center md:text-left">
        &copy; 2025 <span class="text-[#E50914] font-semibold">RuelCine</span>. All rights reserved.
      </p>

      <!-- Social Icons -->
      <div class="flex space-x-5">
        <a href="https://facebook.com" target="_blank"
          class="hover:scale-110 transition-transform duration-300 hover:drop-shadow-[0_0_10px_rgba(229,9,20,0.8)]">
          <img src="{{ asset('img/facebook.jpg') }}" alt="Facebook" 
               class="w-7 h-7 drop-shadow-[0_0_6px_rgba(229,9,20,0.6)]">
        </a>

        <a href="https://instagram.com" target="_blank"
          class="hover:scale-110 transition-transform duration-300 hover:drop-shadow-[0_0_10px_rgba(229,9,20,0.8)]">
          <img src="{{ asset('img/instagram.jpg') }}" alt="Instagram" 
               class="w-7 h-7 drop-shadow-[0_0_6px_rgba(229,9,20,0.6)]">
        </a>
      </div>
    </div>
  </footer>

</body>
</html>
