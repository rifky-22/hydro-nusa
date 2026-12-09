import { ref } from 'vue';

const isLoginModalOpen = ref(false);
const resetVersion = ref(0);

export function useLoginModal() {
    function openLoginModal({ reset = true } = {}) {
        if (reset) {
            resetVersion.value += 1;
        }
        isLoginModalOpen.value = true;
    }

    function closeLoginModal() {
        isLoginModalOpen.value = false;
    }

    return {
        isLoginModalOpen,
        resetVersion,
        openLoginModal,
        closeLoginModal,
    };
}
