<script setup>
import { onMounted, onUnmounted, ref } from 'vue';

const props = defineProps({
    actionUrl: { type: String, required: true },
    csrfToken: { type: String, required: true },
    oldSenderName: { type: String, default: '' },
    oldMessage: { type: String, default: '' },
    senderNameError: { type: String, default: '' },
    messageError: { type: String, default: '' },
    hasErrors: { type: Boolean, default: false },
});

const isOpen = ref(props.hasErrors);
const senderName = ref(props.oldSenderName);
const message = ref(props.oldMessage);

function toggleChat() {
    isOpen.value = !isOpen.value;
}

function handleKeydown(e) {
    if (e.key === 'Escape' && isOpen.value) {
        isOpen.value = false;
    }
}

onMounted(() => window.addEventListener('keydown', handleKeydown));
onUnmounted(() => window.removeEventListener('keydown', handleKeydown));
</script>

<template>
    <div>
        <!-- Floating Action Buttons -->
        <div class="fixed bottom-5 right-5 z-40 flex flex-col gap-2.5">
            <a
                href="#top"
                aria-label="Kembali ke atas"
                class="w-11 h-11 rounded-xl bg-teal-600 hover:bg-teal-500 text-white shadow-lg flex items-center justify-center transition"
            >
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
                </svg>
            </a>
            <button
                type="button"
                @click="toggleChat"
                aria-label="Buka chat bantuan"
                class="w-11 h-11 rounded-xl bg-teal-600 hover:bg-teal-500 text-white shadow-lg flex items-center justify-center transition cursor-pointer"
            >
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                </svg>
            </button>
        </div>

        <!-- Mini Chat / Hubungi Kami Widget -->
        <aside
            :class="{ 'is-open': isOpen }"
            :aria-hidden="String(!isOpen)"
            aria-label="Chat bantuan HydroNusa"
            class="chat-panel fixed bottom-20 right-5 z-40 w-80 max-w-[calc(100vw-2.5rem)] bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden"
        >
            <div class="bg-teal-600 text-white px-4 py-3 flex items-center justify-between">
                <div>
                    <p class="text-sm font-bold">CS HydroNusa</p>
                    <p class="text-[11px] text-teal-100">Tanya stok, warna, atau garansi</p>
                </div>
                <button
                    type="button"
                    @click="isOpen = false"
                    aria-label="Tutup chat"
                    class="text-teal-100 hover:text-white text-xl leading-none cursor-pointer"
                >
                    &times;
                </button>
            </div>

            <form :action="actionUrl" method="POST" class="p-4 space-y-3">
                <input type="hidden" name="_token" :value="csrfToken" />

                <div>
                    <label for="sender_name" class="block text-xs font-semibold text-slate-700 mb-1">Nama Anda</label>
                    <input
                        id="sender_name"
                        v-model="senderName"
                        type="text"
                        name="sender_name"
                        placeholder="Misal: Budi"
                        class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:outline-none focus:ring-2 focus:ring-teal-500"
                        required
                    />
                    <p v-if="senderNameError" class="mt-1 text-[11px] text-rose-600">{{ senderNameError }}</p>
                </div>

                <div>
                    <label for="chat_message" class="block text-xs font-semibold text-slate-700 mb-1">Pesan</label>
                    <textarea
                        id="chat_message"
                        v-model="message"
                        name="message"
                        rows="3"
                        placeholder="Tulis pertanyaan Anda di sini..."
                        class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:outline-none focus:ring-2 focus:ring-teal-500"
                        required
                    ></textarea>
                    <p v-if="messageError" class="mt-1 text-[11px] text-rose-600">{{ messageError }}</p>
                </div>

                <button type="submit" class="w-full py-2 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold transition cursor-pointer">
                    Kirim Pesan
                </button>
            </form>
        </aside>
    </div>
</template>
