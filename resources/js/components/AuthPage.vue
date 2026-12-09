<script setup>
import { ref } from 'vue';
import { useDemoAuth } from '../composables/useDemoAuth';

const props = defineProps({
    homeUrl: { type: String, required: true },
    demoEmail: { type: String, default: 'tes123@gmail.com' },
    demoPassword: { type: String, default: 'tes123' },
});

const { loginWithDemo, setRedirectFlash } = useDemoAuth();

const isRegisterMode = ref(false);
const loginEmail = ref('');
const loginPassword = ref('');
const showLoginPassword = ref(false);
const loginError = ref('');

const registerName = ref('');
const registerEmail = ref('');
const registerPassword = ref('');
const showRegisterPassword = ref(false);
const registerMessage = ref('');
const registerError = ref('');

function fillDemoCredentials() {
    loginEmail.value = props.demoEmail;
    loginPassword.value = props.demoPassword;
    loginError.value = '';
}

function handleLoginSubmit() {
    loginError.value = '';

    if (
        loginEmail.value.trim().toLowerCase() !== props.demoEmail.toLowerCase() ||
        loginPassword.value !== props.demoPassword
    ) {
        loginError.value = `Kredensial tidak cocok. Gunakan akun demo: ${props.demoEmail} / ${props.demoPassword}`;
        return;
    }

    loginWithDemo(props.demoEmail, 'Rifky Pratama');
    setRedirectFlash(`Selamat datang kembali, ${props.demoEmail}!`);
    window.location.href = props.homeUrl;
}

function handleRegisterSubmit() {
    registerError.value = '';
    registerMessage.value = '';

    if (!registerName.value.trim() || !registerEmail.value.trim() || registerPassword.value.length < 6) {
        registerError.value = 'Lengkapi nama, email valid, dan password minimal 6 karakter.';
        return;
    }

    loginWithDemo(registerEmail.value.trim(), registerName.value.trim());
    setRedirectFlash(`Akun demo ${registerName.value.trim()} berhasil dibuat dan langsung masuk!`);
    window.location.href = props.homeUrl;
}
</script>

<template>
    <div class="auth-page-bg min-h-screen flex flex-col justify-between p-4 sm:p-6 lg:p-8">
        <!-- Top Bar -->
        <header class="max-w-5xl w-full mx-auto flex items-center justify-between">
            <a :href="homeUrl" class="inline-flex items-center gap-2.5 group">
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

            <a
                :href="homeUrl"
                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-white/90 hover:bg-white text-slate-700 hover:text-teal-700 text-xs sm:text-sm font-semibold border border-slate-200 shadow-xs transition"
            >
                <span aria-hidden="true">&larr;</span>
                <span>Kembali ke Beranda</span>
            </a>
        </header>

        <!-- Animated Sliding Login & Register Container -->
        <main class="flex-1 flex items-center justify-center py-6">
            <div class="auth-container" :class="{ active: isRegisterMode }">
                <!-- Login Form Box -->
                <div class="auth-form-box login">
                    <form @submit.prevent="handleLoginSubmit" class="w-full text-left">
                        <div class="text-center mb-5">
                            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Masuk</h1>
                            <p class="mt-1 text-xs text-slate-500">Masuk ke akun HydroNusa Anda</p>
                        </div>

                        <!-- Demo Credentials Helper -->
                        <div class="mb-4 rounded-xl bg-teal-50 border border-teal-200 px-3.5 py-2.5 flex items-center justify-between gap-2">
                            <div class="text-[11px] text-teal-900 leading-snug">
                                <p class="font-bold">Akun Demo:</p>
                                <p>{{ demoEmail }} &middot; {{ demoPassword }}</p>
                            </div>
                            <button
                                type="button"
                                @click="fillDemoCredentials"
                                class="shrink-0 px-2.5 py-1.5 rounded-lg bg-teal-600 hover:bg-teal-700 text-white text-[11px] font-bold transition cursor-pointer"
                            >
                                Isi Demo
                            </button>
                        </div>

                        <div v-if="loginError" class="mb-4 rounded-xl bg-rose-50 border border-rose-200 px-3.5 py-2.5 text-xs text-rose-700 font-medium">
                            {{ loginError }}
                        </div>

                        <div class="space-y-3.5">
                            <div class="relative">
                                <input
                                    v-model="loginEmail"
                                    type="email"
                                    aria-label="Email"
                                    placeholder="Email (tes123@gmail.com)"
                                    required
                                    class="w-full pl-4 pr-11 py-3 rounded-xl bg-slate-100 border border-transparent focus:bg-white focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 text-sm text-slate-800 outline-none transition"
                                />
                                <svg class="w-5 h-5 text-slate-400 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>

                            <div class="relative">
                                <input
                                    v-model="loginPassword"
                                    :type="showLoginPassword ? 'text' : 'password'"
                                    aria-label="Password"
                                    placeholder="Password (tes123)"
                                    required
                                    class="w-full pl-4 pr-11 py-3 rounded-xl bg-slate-100 border border-transparent focus:bg-white focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 text-sm text-slate-800 outline-none transition"
                                />
                                <button
                                    type="button"
                                    @click="showLoginPassword = !showLoginPassword"
                                    :aria-label="showLoginPassword ? 'Sembunyikan password' : 'Lihat password'"
                                    class="text-slate-400 hover:text-slate-700 absolute right-3.5 top-1/2 -translate-y-1/2 cursor-pointer"
                                >
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="mt-2.5 mb-4 text-right">
                            <button type="button" @click="fillDemoCredentials" class="text-xs font-semibold text-teal-600 hover:text-teal-700 cursor-pointer">
                                Lupa password? Pakai akun demo
                            </button>
                        </div>

                        <button
                            type="submit"
                            class="w-full py-3 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm shadow-md shadow-teal-600/20 transition cursor-pointer"
                        >
                            Masuk Sekarang
                        </button>
                    </form>
                </div>

                <!-- Register Form Box -->
                <div class="auth-form-box register">
                    <form @submit.prevent="handleRegisterSubmit" class="w-full text-left">
                        <div class="text-center mb-5">
                            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Daftar Akun</h1>
                            <p class="mt-1 text-xs text-slate-500">Buat akun member demo HydroNusa</p>
                        </div>

                        <div v-if="registerError" class="mb-3 rounded-xl bg-rose-50 border border-rose-200 px-3.5 py-2 text-xs text-rose-700 font-medium">
                            {{ registerError }}
                        </div>
                        <div v-if="registerMessage" class="mb-3 rounded-xl bg-teal-50 border border-teal-200 px-3.5 py-2 text-xs text-teal-800 font-medium">
                            {{ registerMessage }}
                        </div>

                        <div class="space-y-3">
                            <div class="relative">
                                <input
                                    v-model="registerName"
                                    type="text"
                                    aria-label="Nama lengkap"
                                    placeholder="Nama Lengkap"
                                    required
                                    class="w-full pl-4 pr-11 py-3 rounded-xl bg-slate-100 border border-transparent focus:bg-white focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 text-sm text-slate-800 outline-none transition"
                                />
                                <svg class="w-5 h-5 text-slate-400 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>

                            <div class="relative">
                                <input
                                    v-model="registerEmail"
                                    type="email"
                                    aria-label="Email pendaftaran"
                                    placeholder="Email"
                                    required
                                    class="w-full pl-4 pr-11 py-3 rounded-xl bg-slate-100 border border-transparent focus:bg-white focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 text-sm text-slate-800 outline-none transition"
                                />
                                <svg class="w-5 h-5 text-slate-400 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>

                            <div class="relative">
                                <input
                                    v-model="registerPassword"
                                    :type="showRegisterPassword ? 'text' : 'password'"
                                    aria-label="Password pendaftaran"
                                    placeholder="Password (min. 6 karakter)"
                                    required
                                    class="w-full pl-4 pr-11 py-3 rounded-xl bg-slate-100 border border-transparent focus:bg-white focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 text-sm text-slate-800 outline-none transition"
                                />
                                <button
                                    type="button"
                                    @click="showRegisterPassword = !showRegisterPassword"
                                    :aria-label="showRegisterPassword ? 'Sembunyikan password' : 'Lihat password'"
                                    class="text-slate-400 hover:text-slate-700 absolute right-3.5 top-1/2 -translate-y-1/2 cursor-pointer"
                                >
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <button
                            type="submit"
                            class="mt-5 w-full py-3 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm shadow-md shadow-teal-600/20 transition cursor-pointer"
                        >
                            Daftar Sekarang
                        </button>
                    </form>
                </div>

                <!-- Sliding Curtain Panels -->
                <div class="auth-toggle-box">
                    <div class="auth-toggle-panel toggle-left">
                        <h2 class="text-2xl sm:text-3xl font-extrabold">Halo, Selamat Datang!</h2>
                        <p class="mt-2 mb-5 text-xs sm:text-sm text-teal-50/90 max-w-xs">
                            Belum punya akun HydroNusa? Daftar sekarang untuk menikmati garansi &amp; promo eksklusif.
                        </p>
                        <button
                            type="button"
                            @click="isRegisterMode = true"
                            class="px-8 py-2.5 rounded-xl border-2 border-white text-white font-bold text-sm hover:bg-white hover:text-teal-700 transition cursor-pointer"
                        >
                            Daftar
                        </button>
                    </div>

                    <div class="auth-toggle-panel toggle-right">
                        <h2 class="text-2xl sm:text-3xl font-extrabold">Selamat Datang Kembali!</h2>
                        <p class="mt-2 mb-5 text-xs sm:text-sm text-teal-50/90 max-w-xs">
                            Sudah punya akun HydroNusa? Masuk dengan akun Anda untuk melanjutkan.
                        </p>
                        <button
                            type="button"
                            @click="isRegisterMode = false"
                            class="px-8 py-2.5 rounded-xl border-2 border-white text-white font-bold text-sm hover:bg-white hover:text-teal-700 transition cursor-pointer"
                        >
                            Masuk
                        </button>
                    </div>
                </div>
            </div>
        </main>

        <footer class="text-center text-xs text-slate-500 py-2">
            &copy; {{ new Date().getFullYear() }} HydroNusa &middot; Demo Autentikasi Frontend (Vue 3)
        </footer>
    </div>
</template>
