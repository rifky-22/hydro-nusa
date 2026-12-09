@php
    $hasLoginErrors = $errors->has('email') || $errors->has('password');
@endphp

<div
    data-login-modal
    data-auto-open="{{ $hasLoginErrors ? 'true' : 'false' }}"
    aria-hidden="{{ $hasLoginErrors ? 'false' : 'true' }}"
    role="dialog"
    aria-modal="true"
    aria-labelledby="login-modal-title"
    class="modal-overlay fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-xs flex items-center justify-center p-4"
>
    <div class="modal-panel relative w-full max-w-sm bg-white rounded-2xl shadow-2xl border border-slate-200 p-6 pt-8">
        <button
            type="button"
            data-close-login
            aria-label="Tutup modal"
            class="absolute top-3.5 right-3.5 w-8 h-8 rounded-lg text-slate-500 hover:text-slate-900 hover:bg-slate-100 flex items-center justify-center text-xl leading-none transition cursor-pointer"
        >
            &times;
        </button>

        <div class="mb-5">
            <h2 id="login-modal-title" class="text-xl font-extrabold text-slate-900">Masuk ke HydroNusa</h2>
            <p class="mt-1 text-xs text-slate-500">Pantau pesanan &amp; klaim garansi resmi botol minum Anda.</p>
        </div>

        <form action="{{ route('login.demo') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="login-email" class="block text-sm font-semibold text-slate-700 mb-1.5">Email</label>
                <input
                    type="email"
                    id="login-email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="john@example.com"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                    required
                />
                @error('email')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="login-password" class="block text-sm font-semibold text-slate-700 mb-1.5">Password</label>
                <input
                    type="password"
                    id="login-password"
                    name="password"
                    placeholder="Minimal 6 karakter"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                    required
                />
                @error('password')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-2 flex items-center justify-end gap-2.5">
                <button
                    type="button"
                    data-close-login
                    class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold transition cursor-pointer"
                >
                    Batal
                </button>
                <button
                    type="submit"
                    class="px-5 py-2 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold shadow-sm transition cursor-pointer"
                >
                    Masuk
                </button>
            </div>
        </form>
    </div>
</div>
