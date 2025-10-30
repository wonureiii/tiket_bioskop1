<nav class="bg-gradient-to-r from-[#0B0C2A] via-[#101127] to-[#0B0C2A] px-6 md:px-16 py-4 flex items-center justify-between shadow-2xl sticky top-0 z-50 backdrop-blur-md border-b border-[#E50914]/20">
    <!-- Left: Logo -->
    <div class="flex items-center space-x-3 group cursor-pointer">
        <img src="{{ asset('img/logo.png') }}" alt="Logo"
             class="h-10 md:h-12 w-auto transform group-hover:scale-110 transition-all duration-300 drop-shadow-lg group-hover:drop-shadow-[0_0_15px_rgba(229,9,20,0.6)]">

        <!-- ✅ Teks RUELCINE sekarang putih, tetap glow saat hover -->
        <span class="text-white font-extrabold text-xl md:text-2xl tracking-wider drop-shadow-[0_0_8px_rgba(255,255,255,0.6)] hover:text-[#E50914] hover:drop-shadow-[0_0_15px_rgba(229,9,20,1)] transition-all duration-300">
            RUELCINE
        </span>
    </div>

    <!-- Right: Menu + Auth -->
    <div class="flex items-center space-x-6 md:space-x-10">
        <!-- Menu Utama -->
        <a href="/" class="text-white font-medium text-base md:text-lg hover:text-[#E50914] transition-all duration-300 relative after:content-[''] after:absolute after:bottom-[-4px] after:left-0 after:w-0 after:h-[2px] after:bg-gradient-to-r after:from-[#E50914] after:to-[#FF3C3C] hover:after:w-full after:transition-all after:duration-300">
            Home
        </a>
        <a href="/profil" class="text-white font-medium text-base md:text-lg hover:text-[#E50914] transition-all duration-300 relative after:content-[''] after:absolute after:bottom-[-4px] after:left-0 after:w-0 after:h-[2px] after:bg-gradient-to-r after:from-[#E50914] after:to-[#FF3C3C] hover:after:w-full after:transition-all after:duration-300">
            Profil
        </a>

        @auth
        <a href="/transaksi" class="text-white font-medium text-base md:text-lg hover:text-[#E50914] transition-all duration-300 relative after:content-[''] after:absolute after:bottom-[-4px] after:left-0 after:w-0 after:h-[2px] after:bg-gradient-to-r after:from-[#E50914] after:to-[#FF3C3C] hover:after:w-full after:transition-all after:duration-300">
            Transaksi
        </a>
        @endauth

        <div class="hidden md:block h-8 border-l border-[#E50914]/30 mx-3"></div>

        <!-- Blade Auth Check -->
        @guest
            <a href="{{ route('login') }}" 
               class="bg-gradient-to-r from-[#E50914] to-[#B00610] text-white font-semibold px-6 md:px-8 py-2.5 rounded-lg hover:from-[#B00610] hover:to-[#E50914] transform hover:scale-105 hover:shadow-lg hover:shadow-red-600/50 transition-all duration-300 relative overflow-hidden before:content-[''] before:absolute before:top-0 before:left-[-100%] before:w-full before:h-full before:bg-gradient-to-r before:from-transparent before:via-white/20 before:to-transparent hover:before:left-[100%] before:transition-all before:duration-500">
                Login
            </a>
            <a href="{{ route('register') }}" 
               class="bg-white text-[#E50914] font-semibold px-7 md:px-9 py-2.5 rounded-lg hover:bg-gradient-to-r hover:from-white hover:to-red-50 transform hover:scale-105 transition-all duration-300 border border-red-200/50 hover:shadow-lg hover:shadow-red-400/40">
                Register
            </a>
        @endguest

        @auth
            <span class="text-gray-300 text-sm md:text-base px-3">Halo, {{ Auth::user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" 
                        class="bg-[#E50914] text-white font-semibold px-5 py-2 rounded-lg hover:bg-[#B00610] transition-all duration-300">
                    Logout
                </button>
            </form>
        @endauth
    </div>
</nav>
