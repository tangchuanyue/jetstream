<script setup>
import { computed, onMounted, onUnmounted, ref } from 'vue';
import { router } from '@inertiajs/vue3';

const THEME_KEY = 'theme';
const THEMES = {
    LIGHT: 'light',
    DARK: 'dark',
    SYSTEM: 'system',
};

const currentTheme = ref(THEMES.SYSTEM);
const open = ref(false);

const themes = [
    { value: THEMES.LIGHT, label: 'Light', icon: 'sun' },
    { value: THEMES.DARK, label: 'Dark', icon: 'moon' },
    { value: THEMES.SYSTEM, label: 'System', icon: 'computer' },
];

const getSystemTheme = () => {
    if (typeof window !== 'undefined' && window.matchMedia) {
        return window.matchMedia('(prefers-color-scheme: dark)').matches ? THEMES.DARK : THEMES.LIGHT;
    }
    return THEMES.LIGHT;
};

const applyTheme = (theme) => {
    const effectiveTheme = theme === THEMES.SYSTEM ? getSystemTheme() : theme;
    if (effectiveTheme === THEMES.DARK) {
        document.documentElement.classList.add('dark');
    } else {
        document.documentElement.classList.remove('dark');
    }
};

const setCookie = (name, value, days = 365) => {
    const date = new Date();
    date.setTime(date.getTime() + days * 24 * 60 * 60 * 1000);
    const expires = '; expires=' + date.toUTCString();
    document.cookie = name + '=' + (value || '') + expires + '; path=/; SameSite=Lax';
};

const setTheme = (theme) => {
    currentTheme.value = theme;
    localStorage.setItem(THEME_KEY, theme);
    setCookie(THEME_KEY, theme);
    applyTheme(theme);
    open.value = false;
};

const initTheme = () => {
    const serverTheme = window.__INITIAL_THEME__;
    if (serverTheme && Object.values(THEMES).includes(serverTheme)) {
        currentTheme.value = serverTheme;
    } else {
        const savedTheme = localStorage.getItem(THEME_KEY);
        if (savedTheme && Object.values(THEMES).includes(savedTheme)) {
            currentTheme.value = savedTheme;
        }
    }
    applyTheme(currentTheme.value);
};

const currentThemeLabel = computed(() => {
    const theme = themes.find(t => t.value === currentTheme.value);
    return theme ? theme.label : 'System';
});

const currentThemeIcon = computed(() => {
    if (currentTheme.value === THEMES.SYSTEM) {
        return getSystemTheme() === THEMES.DARK ? 'moon' : 'sun';
    }
    const theme = themes.find(t => t.value === currentTheme.value);
    return theme ? theme.icon : 'sun';
});

const closeOnEscape = (e) => {
    if (open.value && e.key === 'Escape') {
        open.value = false;
    }
};

const handleSystemThemeChange = () => {
    if (currentTheme.value === THEMES.SYSTEM) {
        applyTheme(THEMES.SYSTEM);
    }
};

onMounted(() => {
    initTheme();
    document.addEventListener('keydown', closeOnEscape);
    if (typeof window !== 'undefined' && window.matchMedia) {
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', handleSystemThemeChange);
    }
});

onUnmounted(() => {
    document.removeEventListener('keydown', closeOnEscape);
    if (typeof window !== 'undefined' && window.matchMedia) {
        window.matchMedia('(prefers-color-scheme: dark)').removeEventListener('change', handleSystemThemeChange);
    }
});
</script>

<template>
    <div class="relative">
        <button
            type="button"
            class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 dark:text-gray-500 hover:text-gray-500 dark:hover:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:bg-gray-100 dark:focus:bg-gray-700 focus:text-gray-500 dark:focus:text-gray-400 transition duration-150 ease-in-out"
            @click="open = !open"
            :aria-label="'Toggle theme: ' + currentThemeLabel"
        >
            <svg v-if="currentThemeIcon === 'sun'" class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" />
            </svg>
            <svg v-else-if="currentThemeIcon === 'moon'" class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
            </svg>
        </button>

        <div v-show="open" class="fixed inset-0 z-40" @click="open = false" />

        <transition
            enter-active-class="transition ease-out duration-200"
            enter-from-class="transform opacity-0 scale-95"
            enter-to-class="transform opacity-100 scale-100"
            leave-active-class="transition ease-in duration-75"
            leave-from-class="transform opacity-100 scale-100"
            leave-to-class="transform opacity-0 scale-95"
        >
            <div
                v-show="open"
                class="absolute z-50 end-0 mt-2 w-36 rounded-md shadow-lg ltr:origin-top-right rtl:origin-top-left"
                style="display: none;"
            >
                <div class="rounded-md ring-1 ring-black ring-opacity-5 py-1 bg-white dark:bg-gray-700">
                    <button
                        v-for="theme in themes"
                        :key="theme.value"
                        type="button"
                        class="w-full flex items-center px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-600 transition duration-150 ease-in-out"
                        :class="{ 'bg-gray-100 dark:bg-gray-600': currentTheme === theme.value }"
                        @click="setTheme(theme.value)"
                    >
                        <svg v-if="theme.icon === 'sun'" class="me-2 size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" />
                        </svg>
                        <svg v-else-if="theme.icon === 'moon'" class="me-2 size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                        </svg>
                        <svg v-else-if="theme.icon === 'computer'" class="me-2 size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25m18 0A2.25 2.25 0 0018.75 3H5.25A2.25 2.25 0 003 5.25m18 0v12a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 17.25v-12" />
                        </svg>
                        <span>{{ theme.label }}</span>
                        <svg
                            v-if="currentTheme === theme.value"
                            class="ms-auto size-4 text-green-500"
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="2"
                            stroke="currentColor"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                    </button>
                </div>
            </div>
        </transition>
    </div>
</template>
