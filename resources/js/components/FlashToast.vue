<script setup>
import { computed, onMounted, watch } from 'vue';
import { useDemoAuth } from '../composables/useDemoAuth';

const props = defineProps({
    message: { type: String, default: '' },
});

const { flashMessage, consumeRedirectFlash, triggerFlash, clearFlash } = useDemoAuth();

const activeMessage = computed(() => flashMessage.value || props.message);

let hideTimer = null;

function scheduleHide() {
    if (hideTimer) clearTimeout(hideTimer);
    if (!activeMessage.value) return;
    hideTimer = setTimeout(() => {
        clearFlash();
    }, 5000);
}

onMounted(() => {
    const redirected = consumeRedirectFlash();
    if (redirected) {
        triggerFlash(redirected);
    } else if (props.message) {
        triggerFlash(props.message);
    }
    scheduleHide();
});

watch(activeMessage, () => {
    scheduleHide();
});
</script>

<template>
    <div
        v-if="flashMessage"
        role="status"
        class="fixed top-20 right-4 sm:right-6 z-50 max-w-sm bg-slate-900 text-white px-4 py-3 rounded-2xl shadow-xl border border-teal-500/40 flex items-start gap-3"
    >
        <span class="mt-0.5 w-5 h-5 rounded-full bg-teal-500 text-slate-950 flex items-center justify-center shrink-0">
            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
        </span>
        <p class="text-xs sm:text-sm leading-relaxed flex-1">{{ flashMessage }}</p>
        <button
            type="button"
            @click="clearFlash"
            aria-label="Tutup notifikasi"
            class="text-slate-400 hover:text-white text-lg leading-none cursor-pointer"
        >
            &times;
        </button>
    </div>
</template>
