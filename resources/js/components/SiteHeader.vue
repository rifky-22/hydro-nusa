<script setup>
import { ref } from 'vue';
import { useLoginModal } from '../composables/useLoginModal';

const props = defineProps({
    homeUrl: { type: String, required: true },
    productsUrl: { type: String, required: true },
    isProductsActive: { type: Boolean, default: false },
});

const { openLoginModal } = useLoginModal();
const isMobileMenuOpen = ref(false);

function handleOpenLogin() {
    isMobileMenuOpen.value = false;
    openLoginModal({ reset: true });
}

function closeMobileMenu() {
    isMobileMenuOpen.value = false;
}
</script>

<template>
    <header class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200">
        <nav aria-label="Navigasi utama" class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 md:h-20 flex items-center justify-between">
            <!-- Brand Logo -->
            <a :href="`${homeUrl}#top`" class="flex items-center gap-2.5 group" aria-label="Beranda HydroNusa">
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
                    <a
                        :href="productsUrl"
                        class="transition"
                        :class="isProductsActive ? 'text-teal-600 font-bold' : 'hover:text-teal-600'"
                    >
                        Produk
                    </a>
                </li>
                <li class="hidden lg:block">
                    <a :href="`${homeUrl}#keunggulan`" class="hover:text-teal-600 transition">Galeri</a>
                </li>
                <li>
                    <a :href="`${homeUrl}#penghargaan`" class="hover:text-teal-600 transition">Blog</a>
                </li>
                <li class="hidden lg:block">
                    <a :href="`${homeUrl}#tentang`" class="hover:text-teal-600 transition">Tentang Kami</a>
                </li>
                <li class="hidden lg:block">
                    <a :href="`${homeUrl}#kontak`" class="hover:text-teal-600 transition">Hubungi Kami</a>
                </li>
                <li>
                    <button
                        type="button"
                        @click="handleOpenLogin"
                        class="inline-flex items-center px-4 py-2 rounded-lg bg-teal-600 text-white hover:bg-teal-700 transition shadow-sm cursor-pointer"
                    >
                        Masuk
                    </button>
                </li>
            </ul>

            <!-- Mobile Hamburger Button -->
            <button
                type="button"
                @click="isMobileMenuOpen = !isMobileMenuOpen"
                :aria-expanded="String(isMobileMenuOpen)"
                aria-controls="mobile-nav-drawer"
                aria-label="Buka menu navigasi"
                class="md:hidden p-2 rounded-lg text-slate-700 hover:bg-slate-100 transition cursor-pointer"
            >
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path
                        v-if="!isMobileMenuOpen"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M4 6h16M4 12h16M4 18h16"
                    />
                    <path
                        v-else
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M6 18L18 6M6 6l12 12"
                    />
                </svg>
            </button>
        </nav>

        <!-- Mobile Navigation Drawer -->
        <div
            v-show="isMobileMenuOpen"
            id="mobile-nav-drawer"
            class="md:hidden bg-white border-t border-slate-200 px-4 py-4 shadow-md"
        >
            <ul class="space-y-2 text-sm font-semibold text-slate-700">
                <li>
                    <a
                        :href="productsUrl"
                        @click="closeMobileMenu"
                        class="block px-3 py-2 rounded-lg transition"
                        :class="isProductsActive ? 'bg-teal-50 text-teal-700 font-bold' : 'hover:bg-teal-50 hover:text-teal-700'"
                    >
                        Produk
                    </a>
                </li>
                <li><a :href="`${homeUrl}#keunggulan`" @click="closeMobileMenu" class="block px-3 py-2 rounded-lg hover:bg-teal-50 hover:text-teal-700 transition">Galeri</a></li>
                <li><a :href="`${homeUrl}#penghargaan`" @click="closeMobileMenu" class="block px-3 py-2 rounded-lg hover:bg-teal-50 hover:text-teal-700 transition">Blog</a></li>
                <li><a :href="`${homeUrl}#tentang`" @click="closeMobileMenu" class="block px-3 py-2 rounded-lg hover:bg-teal-50 hover:text-teal-700 transition">Tentang Kami</a></li>
                <li><a :href="`${homeUrl}#kontak`" @click="closeMobileMenu" class="block px-3 py-2 rounded-lg hover:bg-teal-50 hover:text-teal-700 transition">Hubungi Kami</a></li>
                <li class="pt-2">
                    <button
                        type="button"
                        @click="handleOpenLogin"
                        class="w-full py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-semibold transition cursor-pointer"
                    >
                        Masuk
                    </button>
                </li>
            </ul>
        </div>
    </header>
</template>
