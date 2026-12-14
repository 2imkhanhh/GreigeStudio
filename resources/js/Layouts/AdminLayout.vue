<script setup>
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import ConfirmModal from '@/Components/Admin/ConfirmModal.vue';

const page = usePage();
const mobileOpen = ref(false);
const avatarMenuOpen = ref(false);
const avatarMenuRef = ref(null);
const showFlash = ref(false);
let flashTimer = null;

const user = computed(() => page.props.auth?.user);
const unreadCount = computed(() => page.props.unreadCount || 0);
const logoUrl = computed(() => page.props.siteLogoUrl || '/storage/branding/logo2.svg');
const avatarUrl = computed(() => page.props.adminAvatarUrl || '/images/admin-avatar.svg');
const flashSuccess = computed(() => page.props.flash?.success);
const flashError = computed(() => page.props.flash?.error);

watch(
    () => page.props.flash,
    (flash) => {
        if (flash?.success || flash?.error) {
            showFlash.value = true;
            if (flashTimer) clearTimeout(flashTimer);
            flashTimer = setTimeout(() => {
                showFlash.value = false;
            }, 4000);
        }
    },
    { immediate: true, deep: true }
);

const closeFlash = () => {
    showFlash.value = false;
    if (flashTimer) clearTimeout(flashTimer);
};

const IDLE_TIMEOUT_MS = 30 * 60 * 1000; // 30 minutes
const ACTIVITY_EVENTS = ['mousemove', 'mousedown', 'keydown', 'scroll', 'touchstart', 'click'];
let idleTimer = null;
let lastActivityAt = Date.now();
let lastThrottleAt = 0;

const triggerIdleLogout = () => {
    router.post(
        '/admin/logout',
        { timeout: 1 },
        {
            onError: () => {
                window.location.href = '/admin/login';
            },
        }
    );
};

const resetIdleTimer = () => {
    const now = Date.now();
    if (now - lastThrottleAt < 5000) return;
    lastThrottleAt = now;
    lastActivityAt = now;

    if (idleTimer) clearTimeout(idleTimer);
    idleTimer = setTimeout(triggerIdleLogout, IDLE_TIMEOUT_MS);
};

const handleVisibilityChange = () => {
    if (document.visibilityState === 'visible') {
        if (Date.now() - lastActivityAt >= IDLE_TIMEOUT_MS) {
            triggerIdleLogout();
        } else {
            lastThrottleAt = 0;
            resetIdleTimer();
        }
    }
};

const handleClickOutside = (event) => {
    if (avatarMenuRef.value && !avatarMenuRef.value.contains(event.target)) {
        avatarMenuOpen.value = false;
    }
};

onMounted(() => {
    document.addEventListener('click', handleClickOutside);
    ACTIVITY_EVENTS.forEach((evt) => window.addEventListener(evt, resetIdleTimer, { passive: true }));
    document.addEventListener('visibilitychange', handleVisibilityChange);
    idleTimer = setTimeout(triggerIdleLogout, IDLE_TIMEOUT_MS);
});

onBeforeUnmount(() => {
    document.removeEventListener('click', handleClickOutside);
    ACTIVITY_EVENTS.forEach((evt) => window.removeEventListener(evt, resetIdleTimer));
    document.removeEventListener('visibilitychange', handleVisibilityChange);
    if (idleTimer) clearTimeout(idleTimer);
    if (flashTimer) clearTimeout(flashTimer);
});

const navGroups = [
    {
        title: 'Tổng quan',
        items: [
            { label: 'Dashboard', href: '/admin', match: (url) => url === '/admin' },
            { label: 'Cài đặt chung', href: '/admin/settings', match: (url) => url.startsWith('/admin/settings') },
            { label: 'Hộp thư Liên hệ', href: '/admin/messages', match: (url) => url.startsWith('/admin/messages'), badge: true },
        ],
    },
    {
        title: 'Nội dung từng trang',
        items: [
            { label: 'Home', href: '/admin/pages/home', match: (url) => url === '/admin/pages/home' },
            { label: 'About Us', href: '/admin/pages/about', match: (url) => url === '/admin/pages/about' },
            { label: 'Services', href: '/admin/pages/services', match: (url) => url === '/admin/pages/services' },
            { label: 'FAQ', href: '/admin/pages/faq', match: (url) => url === '/admin/pages/faq' },
            { label: 'Policy', href: '/admin/pages/policy', match: (url) => url === '/admin/pages/policy' },
            { label: 'Contact', href: '/admin/pages/contact', match: (url) => url === '/admin/pages/contact' },
        ],
    },
];

const logout = () => {
    avatarMenuOpen.value = false;
    router.post('/admin/logout');
};
</script>

<template>
    <div class="min-h-screen flex bg-greige-50 text-greige-800">
        <!-- Mobile backdrop -->
        <div v-if="mobileOpen" class="fixed inset-0 z-30 bg-greige-900/40 lg:hidden" @click="mobileOpen = false" />

        <!-- Sidebar -->
        <aside :class="[
            'fixed inset-y-0 left-0 z-40 w-64 h-screen bg-white border-r border-greige-200 flex flex-col transition-transform duration-200 lg:translate-x-0',
            mobileOpen ? 'translate-x-0' : '-translate-x-full',
        ]">
            <div class="px-5 h-16 border-b border-greige-200 flex items-center justify-between shrink-0">
                <Link href="/admin" class="flex items-center">
                <img :src="logoUrl" alt="Greige Studio" class="h-8 w-auto max-w-[168px] object-contain" />
                </Link>
                <button type="button" class="lg:hidden text-greige-500 hover:text-greige-800 text-xl"
                    @click="mobileOpen = false">
                    &times;
                </button>
            </div>

            <nav class="flex-1 overflow-y-auto px-3 py-5 space-y-6">
                <div v-for="group in navGroups" :key="group.title">
                    <p class="px-3 mb-2 text-[11px] font-medium uppercase tracking-[0.12em] text-greige-400">
                        {{ group.title }}
                    </p>
                    <ul class="space-y-1">
                        <li v-for="item in group.items" :key="item.href">
                            <Link :href="item.href" @click="mobileOpen = false" :class="[
                                'flex items-center justify-between px-3 py-2 rounded-md text-sm font-medium transition-colors',
                                item.match(page.url)
                                    ? 'bg-greige-600 text-white'
                                    : 'text-greige-700 hover:bg-greige-100 hover:text-greige-900',
                            ]">
                            <span>{{ item.label }}</span>
                            <span v-if="item.badge && unreadCount > 0" :class="[
                                'px-2 py-0.5 text-xs rounded-full font-medium',
                                item.match(page.url) ? 'bg-white text-greige-800' : 'bg-greige-600 text-white',
                            ]">
                                {{ unreadCount }}
                            </span>
                            </Link>
                        </li>
                    </ul>
                </div>
            </nav>
        </aside>

        <!-- Main content -->
        <div class="flex-1 flex flex-col min-w-0 lg:pl-64">
            <header
                class="sticky top-0 z-20 bg-white/95 backdrop-blur border-b border-greige-200 px-4 sm:px-8 h-16 flex items-center justify-between">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" class="lg:hidden p-2 rounded border border-greige-200 text-greige-700"
                        @click="mobileOpen = true" aria-label="Open menu">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <div class="truncate">
                        <slot name="header">
                            <h1 class="text-lg sm:text-xl font-medium text-greige-800">Quản trị nội dung</h1>
                        </slot>
                    </div>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <!-- Header Right Avatar Dropdown -->
                    <div ref="avatarMenuRef" class="relative">
                        <button type="button" @click="avatarMenuOpen = !avatarMenuOpen"
                            class="flex items-center gap-2 p-1 rounded-full hover:bg-greige-100 transition-colors focus:outline-none focus:ring-2 focus:ring-greige-400"
                            aria-label="Tài khoản quản trị">
                            <img :src="avatarUrl" :alt="user?.name || 'Admin'"
                                class="w-9 h-9 rounded-full object-cover border border-greige-300 bg-greige-100" />
                        </button>

                        <div v-if="avatarMenuOpen"
                            class="absolute right-0 mt-2 w-60 bg-white border border-greige-200 rounded-md shadow-lg py-2 z-50">
                            <div class="px-4 py-2.5 border-b border-greige-100">
                                <p class="text-sm font-medium text-greige-800 truncate">{{ user?.name }}</p>
                            </div>
                            <Link href="/admin/password" @click="avatarMenuOpen = false"
                                class="block px-4 py-2 text-sm text-greige-700 hover:bg-greige-50">
                            Đổi mật khẩu
                            </Link>
                            <button type="button" @click="logout"
                                class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                Đăng xuất
                            </button>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-8 max-w-6xl w-full mx-auto">
                <slot />
            </main>
        </div>

        <!-- Bottom-Right Toast Notification -->
        <Transition
            enter-active-class="transition duration-200 ease-out"
            enter-from-class="translate-y-3 opacity-0"
            enter-to-class="translate-y-0 opacity-100"
            leave-active-class="transition duration-150 ease-in"
            leave-from-class="translate-y-0 opacity-100"
            leave-to-class="translate-y-2 opacity-0"
        >
            <div
                v-if="showFlash && (flashSuccess || flashError)"
                class="fixed bottom-5 right-5 z-50 w-[calc(100%-2.5rem)] max-w-sm"
                role="status"
                aria-live="polite"
            >
                <div
                    :class="[
                        'bg-white border border-greige-200 border-l-4 rounded-md shadow-lg px-4 py-3.5 flex items-start gap-3',
                        flashError ? 'border-l-red-600' : 'border-l-greige-600',
                    ]"
                >
                    <svg
                        v-if="!flashError"
                        class="w-5 h-5 text-greige-600 shrink-0 mt-0.5"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <svg
                        v-else
                        class="w-5 h-5 text-red-600 shrink-0 mt-0.5"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M12 3a9 9 0 100 18 9 9 0 000-18z" />
                    </svg>
                    <p class="text-sm text-greige-800 flex-1 leading-snug">
                        {{ flashError || flashSuccess }}
                    </p>
                    <button
                        type="button"
                        @click="closeFlash"
                        class="text-greige-400 hover:text-greige-800 text-lg leading-none shrink-0"
                        aria-label="Đóng thông báo"
                    >
                        &times;
                    </button>
                </div>
            </div>
        </Transition>

        <!-- Global Custom Confirm Popup Modal -->
        <ConfirmModal />
    </div>
</template>
