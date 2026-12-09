import { ref } from 'vue';

const STORAGE_KEY = 'hydronusa_demo_user';
const FLASH_KEY = 'hydronusa_flash';

function readStoredUser() {
    try {
        const raw = localStorage.getItem(STORAGE_KEY);
        return raw ? JSON.parse(raw) : null;
    } catch {
        return null;
    }
}

const currentUser = ref(readStoredUser());
const flashMessage = ref('');

export function useDemoAuth() {
    function loginWithDemo(email, name = 'Rifky Pratama') {
        const user = {
            name,
            email,
            initials: name
                .split(' ')
                .slice(0, 2)
                .map((part) => part[0]?.toUpperCase() || '')
                .join(''),
        };
        localStorage.setItem(STORAGE_KEY, JSON.stringify(user));
        currentUser.value = user;
    }

    function logoutDemo() {
        localStorage.removeItem(STORAGE_KEY);
        currentUser.value = null;
        triggerFlash('Anda telah keluar dari akun demo HydroNusa.');
    }

    function setRedirectFlash(message) {
        sessionStorage.setItem(FLASH_KEY, message);
    }

    function consumeRedirectFlash() {
        const msg = sessionStorage.getItem(FLASH_KEY);
        if (msg) {
            sessionStorage.removeItem(FLASH_KEY);
            return msg;
        }
        return '';
    }

    function triggerFlash(message) {
        flashMessage.value = message;
    }

    function clearFlash() {
        flashMessage.value = '';
    }

    return {
        currentUser,
        flashMessage,
        loginWithDemo,
        logoutDemo,
        setRedirectFlash,
        consumeRedirectFlash,
        triggerFlash,
        clearFlash,
    };
}
