<script setup>
import { onMounted, onUnmounted, ref } from 'vue';
import { useDemoAuth } from '../composables/useDemoAuth';

const props = defineProps({
    homeUrl: { type: String, required: true },
    productsUrl: { type: String, required: true },
    loginUrl: { type: String, required: true },
    isProductsActive: { type: Boolean, default: false },
});

const { currentUser, logoutDemo, triggerFlash } = useDemoAuth();
const isMobileMenuOpen = ref(false);
const isUserMenuOpen = ref(false);
const userMenuRef = ref(null);

function closeAllMenus() {
    isMobileMenuOpen.value = false;
    isUserMenuOpen.value = false;
}

function handleQuickAction(message) {
    isUserMenuOpen.value = false;
    isMobileMenuOpen.value = false;
    triggerFlash(message);
}

function handleLogout() {
    closeAllMenus();
    logoutDemo();
}

function handleDocumentClick(e) {
    if (isUserMenuOpen.value && userMenuRef.value && !userMenuRef.value.contains(e.target)) {
        isUserMenuOpen.value = false;
    }
}

function handleKeydown(e) {
    if (e.key === 'Escape') {
        isUserMenuOpen.value = false;
        isMobileMenuOpen.value = false;
    }
}

onMounted(() => {
    document.addEventListener('click', handleDocumentClick);
    window.addEventListener('keydown', handleKeydown);
});

onUnmounted(() => {
    document.removeEventListener('click', handleDocumentClick);
    window.removeEventListener('keydown', handleKeydown);
});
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

                <!-- Guest State: Tombol Masuk -->
                <li v-if="!currentUser">
                    <a
                        :href="loginUrl"
                        class="inline-flex items-center px-4 py-2 rounded-lg bg-teal-600 text-white hover:bg-teal-700 transition shadow-sm"
                    >
                        Masuk
                    </a>
                </li>

                <!-- Logged-In Demo State: Toolbar Icon + Avatar Dropdown -->
                <li v-else ref="userMenuRef" class="relative flex items-center gap-1.5">
                    <button
                        type="button"
                        @click="handleQuickAction('Tidak ada notifikasi baru saat ini.')"
                        aria-label="Notifikasi"
                        class="relative p-2 rounded-lg text-slate-500 hover:text-teal-600 hover:bg-slate-100 transition cursor-pointer"
                    >
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-teal-500"></span>
                    </button>

                    <button
                        type="button"
                        @click="handleQuickAction('Produk favorit Anda tersimpan di akun demo.')"
                        aria-label="Favorit"
                        class="p-2 rounded-lg text-slate-500 hover:text-rose-500 hover:bg-slate-100 transition cursor-pointer"
                    >
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                    </button>

                    <a
                        :href="productsUrl"
                        aria-label="Keranjang belanja"
                        class="p-2 rounded-lg text-slate-500 hover:text-teal-600 hover:bg-slate-100 transition"
                    >
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </a>

                    <button
                        type="button"
                        @click="isUserMenuOpen = !isUserMenuOpen"
                        :aria-expanded="String(isUserMenuOpen)"
                        aria-label="Menu akun pengguna"
                        class="ml-1 inline-flex items-center gap-2 pl-1 pr-2 py-1 rounded-full hover:bg-slate-100 transition cursor-pointer"
                    >
                        <span class="w-9 h-9 rounded-full bg-gradient-to-br from-teal-500 to-emerald-700 text-white font-bold text-xs flex items-center justify-center shadow-sm ring-2 ring-teal-100">
                            {{ currentUser.initials || 'HN' }}
                        </span>
                        <svg class="w-4 h-4 text-slate-400 transition" :class="{ 'rotate-180': isUserMenuOpen }" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <!-- User Dropdown Menu -->
                    <div
                        v-show="isUserMenuOpen"
                        class="absolute right-0 top-13 w-56 bg-white rounded-2xl shadow-xl border border-slate-200/90 py-2 z-50"
                    >
                        <div class="px-4 py-2.5 border-b border-slate-100">
                            <p class="text-sm font-bold text-slate-900 truncate">{{ currentUser.name }}</p>
                            <p class="text-xs text-slate-500 truncate">{{ currentUser.email }}</p>
                        </div>

                        <div class="py-1.5 text-sm font-medium text-slate-600">
                            <button
                                type="button"
                                @click="handleQuickAction('Menampilkan Dashboard akun demo HydroNusa.')"
                                class="w-full px-4 py-2 flex items-center gap-3 hover:bg-teal-50 hover:text-teal-700 transition cursor-pointer text-left"
                            >
                                <svg class="w-4 h-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                </svg>
                                <span>Dashboard</span>
                            </button>

                            <a
                                :href="productsUrl"
                                @click="isUserMenuOpen = false"
                                class="w-full px-4 py-2 flex items-center gap-3 hover:bg-teal-50 hover:text-teal-700 transition"
                            >
                                <svg class="w-4 h-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                </svg>
                                <span>My Orders</span>
                            </a>

                            <button
                                type="button"
                                @click="handleQuickAction('Halaman Update Profile tersedia pada mode penuh.')"
                                class="w-full px-4 py-2 flex items-center gap-3 hover:bg-teal-50 hover:text-teal-700 transition cursor-pointer text-left"
                            >
                                <svg class="w-4 h-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                <span>Update Profile</span>
                            </button>
                        </div>

                        <div class="border-t border-slate-100 pt-1.5">
                            <button
                                type="button"
                                @click="handleLogout"
                                class="w-full px-4 py-2 flex items-center gap-3 text-sm font-semibold text-rose-600 hover:bg-rose-50 transition cursor-pointer text-left"
                            >
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                                <span>Logout</span>
                            </button>
                        </div>
                    </div>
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
                        @click="closeAllMenus"
                        class="block px-3 py-2 rounded-lg transition"
                        :class="isProductsActive ? 'bg-teal-50 text-teal-700 font-bold' : 'hover:bg-teal-50 hover:text-teal-700'"
                    >
                        Produk
                    </a>
                </li>
                <li><a :href="`${homeUrl}#keunggulan`" @click="closeAllMenus" class="block px-3 py-2 rounded-lg hover:bg-teal-50 hover:text-teal-700 transition">Galeri</a></li>
                <li><a :href="`${homeUrl}#penghargaan`" @click="closeAllMenus" class="block px-3 py-2 rounded-lg hover:bg-teal-50 hover:text-teal-700 transition">Blog</a></li>
                <li><a :href="`${homeUrl}#tentang`" @click="closeAllMenus" class="block px-3 py-2 rounded-lg hover:bg-teal-50 hover:text-teal-700 transition">Tentang Kami</a></li>
                <li><a :href="`${homeUrl}#kontak`" @click="closeAllMenus" class="block px-3 py-2 rounded-lg hover:bg-teal-50 hover:text-teal-700 transition">Hubungi Kami</a></li>

                <li v-if="!currentUser" class="pt-2">
                    <a
                        :href="loginUrl"
                        class="block text-center w-full py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-semibold transition"
                    >
                        Masuk
                    </a>
                </li>

                <li v-else class="pt-3 mt-3 border-t border-slate-200 space-y-2">
                    <div class="flex items-center gap-3 px-2 py-1">
                        <span class="w-9 h-9 rounded-full bg-gradient-to-br from-teal-500 to-emerald-700 text-white font-bold text-xs flex items-center justify-center shrink-0">
                            {{ currentUser.initials || 'HN' }}
                        </span>
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-slate-900 truncate">{{ currentUser.name }}</p>
                            <p class="text-xs text-slate-500 truncate">{{ currentUser.email }}</p>
                        </div>
                    </div>
                    <button
                        type="button"
                        @click="handleLogout"
                        class="w-full py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 text-sm font-semibold transition cursor-pointer"
                    >
                        Logout
                    </button>
                </li>
            </ul>
        </div>
    </header>
</template>
