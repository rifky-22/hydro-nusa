@extends('layouts.app')

@section('title', 'HydroNusa')

@section('content')

    <!-- Hero Section -->
    <section aria-labelledby="hero-heading" class="lg:max-w-6xl lg:mx-auto lg:px-8 lg:pt-6">
        <div class="relative overflow-hidden bg-slate-900 lg:rounded-3xl shadow-lg">
            <figure class="relative h-72 sm:h-96 lg:h-[460px]">
                <img
                    src="https://images.unsplash.com/photo-1605608800690-9e496dfdac1c?auto=format&fit=crop&w=1200&q=80"
                    alt="Pengisian botol minum HydroNusa ramah lingkungan di rumah"
                    class="w-full h-full object-cover object-center opacity-80"
                />
                <div class="absolute inset-0 bg-gradient-to-r from-slate-950/85 via-slate-900/55 to-transparent"></div>
            </figure>

            <div class="absolute inset-0 flex items-center">
                <div class="px-6 sm:px-10 lg:px-14 max-w-xl text-white">
                    <span class="inline-block px-3 py-1 mb-3 text-xs font-bold uppercase tracking-wider rounded-full bg-teal-500/20 text-teal-300 border border-teal-400/30">
                        Bebas BPA &amp; Ramah Lingkungan
                    </span>
                    <h1 id="hero-heading" class="text-2xl sm:text-4xl lg:text-5xl font-extrabold leading-tight">
                        Botol Minum Andalan untuk Setiap Aktivitas
                    </h1>
                    <p class="mt-3 text-sm sm:text-base text-slate-200 leading-relaxed">
                        Botol minum modern dengan material food-grade premium, anti bocor, dan desain ergonomis untuk menemani hari Anda.
                    </p>
                    <div class="mt-5 flex flex-wrap gap-3">
                        <a href="#katalog" class="px-5 py-2.5 rounded-xl bg-teal-500 hover:bg-teal-400 text-slate-950 font-bold text-sm transition shadow-md">
                            Lihat Koleksi
                        </a>
                        <a href="#keunggulan" class="px-5 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white font-semibold text-sm border border-white/25 backdrop-blur transition">
                            Pelajari Keunggulan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Keunggulan -->
    <section id="keunggulan" aria-labelledby="keunggulan-heading" class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
        <h2 id="keunggulan-heading" class="sr-only">Keunggulan Botol Minum HydroNusa</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-7">
            @foreach ($features as $feature)
                <article class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 shadow-sm hover:shadow-md transition flex flex-row lg:flex-col items-center lg:items-stretch gap-4">
                    <figure class="{{ $feature['flip_mobile'] ? 'order-2 md:order-1' : 'order-1' }} w-28 h-28 sm:w-32 sm:h-32 lg:w-full lg:h-auto lg:aspect-square shrink-0 overflow-hidden rounded-xl bg-slate-100">
                        <img
                            src="{{ $feature['image'] }}"
                            alt="{{ $feature['alt'] }}"
                            class="w-full h-full object-cover"
                        />
                    </figure>
                    <div class="{{ $feature['flip_mobile'] ? 'order-1 md:order-2' : 'order-2' }} flex-1">
                        <h3 class="text-base sm:text-lg font-bold text-slate-900">{{ $feature['title'] }}</h3>
                        <p class="mt-1.5 text-sm text-slate-600 leading-relaxed">{{ $feature['description'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <!-- Section Katalog Produk Interaktif -->
    <section id="katalog" aria-labelledby="katalog-heading" class="bg-white border-y border-slate-200/80 py-12 lg:py-16">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-teal-600">Koleksi Pilihan</span>
                    <h2 id="katalog-heading" class="mt-1 text-2xl sm:text-3xl font-extrabold text-slate-900">
                        Katalog Produk HydroNusa
                    </h2>
                    <p class="mt-2 text-sm text-slate-600 max-w-xl">
                        Pilih kategori botol minum yang paling pas untuk kebutuhan harian, olahraga, maupun keluarga Anda.
                    </p>
                </div>

                <!-- Category Filter Pills -->
                <div class="flex flex-wrap gap-2" role="group" aria-label="Filter kategori produk">
                    @foreach ($categories as $index => $category)
                        <button
                            type="button"
                            data-filter-btn="{{ $category }}"
                            class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold border transition cursor-pointer {{ $index === 0 ? 'bg-teal-600 text-white border-teal-600 shadow-sm' : 'bg-white text-slate-600 border-slate-200 hover:border-teal-500 hover:text-teal-700' }}"
                        >
                            {{ $category }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                @foreach ($products as $product)
                    <article
                        data-product-card
                        data-category="{{ $product['category'] }}"
                        class="bg-slate-50 rounded-2xl border border-slate-200/80 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col"
                    >
                        <figure class="relative aspect-[4/3] bg-slate-100 overflow-hidden">
                            <img
                                src="{{ $product['image'] }}"
                                alt="{{ $product['name'] }}"
                                class="w-full h-full object-cover hover:scale-105 transition duration-300"
                            />
                            @if ($product['badge'])
                                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[11px] font-bold bg-teal-600 text-white shadow-sm">
                                    {{ $product['badge'] }}
                                </span>
                            @endif
                            <span class="absolute bottom-3 right-3 px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-white/90 text-slate-800 backdrop-blur">
                                {{ $product['capacity'] }}
                            </span>
                        </figure>

                        <div class="p-5 flex-1 flex flex-col">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-teal-600">
                                {{ $product['category'] }}
                            </span>
                            <h3 class="mt-1 text-lg font-bold text-slate-900">{{ $product['name'] }}</h3>
                            <p class="mt-2 text-sm text-slate-600 leading-relaxed flex-1">{{ $product['description'] }}</p>

                            <!-- Interactive Color Swatches -->
                            <div class="mt-4 pt-4 border-t border-slate-200 flex items-center justify-between gap-3">
                                <div>
                                    <p class="text-[11px] text-slate-500">
                                        Warna: <span data-selected-color class="font-semibold text-slate-700">{{ $product['colors'][0]['name'] }}</span>
                                    </p>
                                    <div data-color-group class="mt-1.5 flex items-center gap-2">
                                        @foreach ($product['colors'] as $cIndex => $color)
                                            <button
                                                type="button"
                                                data-color-btn
                                                data-color-name="{{ $color['name'] }}"
                                                aria-label="Pilih warna {{ $color['name'] }}"
                                                style="background-color: {{ $color['hex'] }}"
                                                class="w-5 h-5 rounded-full border border-slate-300 transition cursor-pointer {{ $cIndex === 0 ? 'ring-2 ring-offset-2 ring-teal-600' : '' }}"
                                            ></button>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="text-right">
                                    <p class="text-base font-extrabold text-slate-900">{{ $product['price'] }}</p>
                                    <a href="#tersedia" class="inline-block mt-1 text-xs font-bold text-teal-600 hover:text-teal-700">
                                        Beli sekarang &rarr;
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Section Penghargaan -->
    <section id="penghargaan" aria-labelledby="penghargaan-heading" class="bg-teal-50/70 border-b border-teal-100 py-12 lg:py-16">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-xl mx-auto">
                <h2 id="penghargaan-heading" class="text-2xl sm:text-3xl font-extrabold text-slate-900">
                    Penghargaan
                </h2>
                <p class="mt-2 text-sm text-slate-600">
                    Dipercaya jutaan keluarga Indonesia berkat kualitas material dan inovasi desain berkelanjutan.
                </p>
            </div>

            <div class="mt-10 grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
                @foreach ($awards as $award)
                    <article class="bg-white rounded-2xl p-6 border border-teal-100 shadow-sm text-center flex flex-col items-center">
                        @if ($award['theme'] === 'amber')
                            <div class="w-24 h-24 rounded-2xl bg-amber-50 border border-amber-200 flex items-center justify-center text-amber-500">
                                <svg class="w-12 h-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 21h8m-4-4v4m-5-9a5 5 0 0010 0V4H7v8zm-2-6H4a1 1 0 00-1 1v1a3 3 0 003 3h1m11-5h1a1 1 0 011 1v1a3 3 0 01-3 3h-1" />
                                </svg>
                            </div>
                        @elseif ($award['theme'] === 'teal')
                            <div class="w-24 h-24 rounded-2xl bg-teal-50 border border-teal-200 flex items-center justify-center text-teal-600">
                                <svg class="w-12 h-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15l-3.5 2 1-4L6 10l4-.3L12 6l2 3.7 4 .3-3.5 3 1 4L12 15z" />
                                    <circle cx="12" cy="12" r="9" />
                                </svg>
                            </div>
                        @else
                            <div class="w-24 h-24 rounded-2xl bg-cyan-50 border border-cyan-200 flex items-center justify-center text-cyan-600">
                                <svg class="w-12 h-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                                </svg>
                            </div>
                        @endif
                        <h3 class="mt-4 text-base font-bold text-slate-900">{{ $award['title'] }}</h3>
                        <p class="mt-1 text-xs text-slate-500">{{ $award['subtitle'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Section Tersedia Di -->
    <section id="tersedia" aria-labelledby="tersedia-heading" class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
        <div class="text-center">
            <h2 id="tersedia-heading" class="text-2xl sm:text-3xl font-extrabold text-slate-900">
                Tersedia Di
            </h2>
            <p class="mt-2 text-sm text-slate-600">
                Dapatkan produk resmi HydroNusa melalui official store kesayangan Anda.
            </p>
        </div>

        <div class="mt-8 flex flex-col md:flex-row md:flex-wrap lg:flex-nowrap justify-center items-center gap-3 md:gap-4 md:max-w-lg lg:max-w-none mx-auto">
            @foreach ($marketplaces as $marketplace)
                <a
                    href="{{ $marketplace['url'] }}"
                    class="{{ $marketplace['mobile_order'] }} w-48 md:w-36 lg:w-auto lg:px-7 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-semibold text-sm text-center shadow-sm transition"
                >
                    {{ $marketplace['name'] }}
                </a>
            @endforeach
        </div>
    </section>

@endsection
