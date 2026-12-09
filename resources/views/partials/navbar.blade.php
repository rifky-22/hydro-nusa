<header class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200">
    <nav aria-label="Navigasi utama" class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 md:h-20 flex items-center justify-between">
        <!-- Brand Logo -->
        <a href="{{ route('home') }}#top" class="flex items-center gap-2.5 group" aria-label="Beranda HydroNusa">
            <span class="w-10 h-10 rounded-xl bg-teal-600 text-white flex items-center justify-center shadow-sm group-hover:bg-teal-700 transition">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 3h6m-5 0v2.5L7.5 8A2 2 0 007 9.4V19a2 2 0 002 2h6a2 2 0 002-2V9.4a2 2 0 00-.5-1.4L14 5.5V3" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 13h10" />
                </svg>
            </span>
            <span class="text-xl font-extrabold tracking-tight text-slate-900">
                Hydro<span class="text-teal-600">Nusa</span>
            </span>
        </a>

        <!-- Tablet (3 menu) & Desktop (6 menu) Navigation -->
        <ul class="hidden md:flex items-center gap-6 lg:gap-7 text-sm font-semibold text-slate-600">
            <li>
                <a href="#katalog" class="hover:text-teal-600 transition">Produk</a>
            </li>
            <li class="hidden lg:block">
                <a href="#keunggulan" class="hover:text-teal-600 transition">Galeri</a>
            </li>
            <li>
                <a href="#penghargaan" class="hover:text-teal-600 transition">Blog</a>
            </li>
            <li class="hidden lg:block">
                <a href="#tentang" class="hover:text-teal-600 transition">Tentang Kami</a>
            </li>
            <li class="hidden lg:block">
                <a href="#kontak" class="hover:text-teal-600 transition">Hubungi Kami</a>
            </li>
            <li>
                <button
                    type="button"
                    data-open-login
                    class="inline-flex items-center px-4 py-2 rounded-lg bg-teal-600 text-white hover:bg-teal-700 transition shadow-sm cursor-pointer"
                >
                    Masuk
                </button>
            </li>
        </ul>

        <!-- Mobile Hamburger Button -->
        <button
            type="button"
            data-mobile-toggle
            aria-expanded="false"
            aria-controls="mobile-nav-drawer"
            aria-label="Buka menu navigasi"
            class="md:hidden p-2 rounded-lg text-slate-700 hover:bg-slate-100 transition cursor-pointer"
        >
            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
    </nav>

    <!-- Mobile Navigation Drawer -->
    <div id="mobile-nav-drawer" data-mobile-menu class="hidden md:hidden bg-white border-t border-slate-200 px-4 py-4 shadow-md">
        <ul class="space-y-2 text-sm font-semibold text-slate-700">
            <li><a href="#katalog" class="block px-3 py-2 rounded-lg hover:bg-teal-50 hover:text-teal-700 transition">Produk</a></li>
            <li><a href="#keunggulan" class="block px-3 py-2 rounded-lg hover:bg-teal-50 hover:text-teal-700 transition">Galeri</a></li>
            <li><a href="#penghargaan" class="block px-3 py-2 rounded-lg hover:bg-teal-50 hover:text-teal-700 transition">Blog</a></li>
            <li><a href="#tentang" class="block px-3 py-2 rounded-lg hover:bg-teal-50 hover:text-teal-700 transition">Tentang Kami</a></li>
            <li><a href="#kontak" class="block px-3 py-2 rounded-lg hover:bg-teal-50 hover:text-teal-700 transition">Hubungi Kami</a></li>
            <li class="pt-2">
                <button
                    type="button"
                    data-open-login
                    class="w-full py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-semibold transition cursor-pointer"
                >
                    Masuk
                </button>
            </li>
        </ul>
    </div>
</header>
