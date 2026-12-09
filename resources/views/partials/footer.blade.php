<footer id="tentang" class="bg-slate-900 text-slate-300 mt-auto">
    <div id="kontak" class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

            <!-- Logo & Alamat -->
            <div>
                <a href="{{ route('home') }}#top" class="inline-flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-xl bg-teal-500 text-slate-950 flex items-center justify-center">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 3h6m-5 0v2.5L7.5 8A2 2 0 007 9.4V19a2 2 0 002 2h6a2 2 0 002-2V9.4a2 2 0 00-.5-1.4L14 5.5V3" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 13h10" />
                        </svg>
                    </span>
                    <span class="text-lg font-extrabold text-white">Hydro<span class="text-teal-400">Nusa</span></span>
                </a>

                <address class="not-italic mt-4 space-y-1 text-sm text-slate-400">
                    <p>Jl. Kemang Raya No. 88, Bangka</p>
                    <p>Jakarta Selatan</p>
                    <p>12730</p>
                    <p class="pt-1 text-slate-300 font-medium">Telp: (021) 718-4590</p>
                </address>

                <p class="mt-4 text-xs text-slate-400">
                    <a href="#kontak" class="hover:text-teal-400 transition">Facebook</a>,
                    <a href="#kontak" class="hover:text-teal-400 transition">Twitter</a>,
                    <a href="#kontak" class="hover:text-teal-400 transition">Instagram</a>
                </p>
            </div>

            <!-- Produk -->
            <nav aria-label="Kategori Produk">
                <h3 class="text-sm font-bold uppercase tracking-wider text-white">Produk</h3>
                <ul class="mt-4 space-y-2.5 text-sm text-slate-400">
                    <li><a href="{{ route('products.index') }}" class="hover:text-teal-400 transition">Semua Koleksi</a></li>
                    <li><a href="{{ route('products.index', ['kategori' => 'Botol Harian']) }}" class="hover:text-teal-400 transition">Botol Harian</a></li>
                    <li><a href="{{ route('products.index', ['kategori' => 'Tumbler']) }}" class="hover:text-teal-400 transition">Tumbler Tahan Panas</a></li>
                    <li><a href="{{ route('products.index', ['kategori' => 'Sport']) }}" class="hover:text-teal-400 transition">Botol Sport</a></li>
                    <li><a href="{{ route('products.index', ['kategori' => 'Botol Anak']) }}" class="hover:text-teal-400 transition">Botol Anak</a></li>
                </ul>
            </nav>

            <!-- Perusahaan -->
            <nav aria-label="Informasi Perusahaan">
                <h3 class="text-sm font-bold uppercase tracking-wider text-white">Perusahaan</h3>
                <ul class="mt-4 space-y-2.5 text-sm text-slate-400">
                    <li><a href="{{ route('home') }}#tentang" class="hover:text-teal-400 transition">About</a></li>
                    <li><a href="{{ route('home') }}#kontak" class="hover:text-teal-400 transition">Contact Us</a></li>
                    <li><a href="{{ route('home') }}#tentang" class="hover:text-teal-400 transition">Lowongan Kerja</a></li>
                    <li><a href="{{ route('home') }}#keunggulan" class="hover:text-teal-400 transition">Gallery</a></li>
                    <li><a href="{{ route('home') }}#penghargaan" class="hover:text-teal-400 transition">Blog</a></li>
                    <li><a href="{{ route('home') }}#tentang" class="hover:text-teal-400 transition">Kebijakan Privasi</a></li>
                    <li><a href="{{ route('home') }}#tentang" class="hover:text-teal-400 transition">Syarat dan Ketentuan</a></li>
                </ul>
            </nav>

        </div>
    </div>

    <!-- Bottom Copyright Bar -->
    <div class="bg-slate-950 border-t border-slate-800">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-4 text-center text-xs text-slate-400">
            &copy; {{ date('Y') }} HydroNusa Portfolio &middot; Terinspirasi dari Studi Kasus Frontend Gradin.
        </div>
    </div>
</footer>
