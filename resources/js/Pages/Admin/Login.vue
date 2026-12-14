<script setup>
import { computed, ref } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';

const page = usePage();
const logoUrl = computed(() => page.props.siteLogoUrl || '/storage/branding/logo2.svg');
const flashError = computed(() => page.props.flash?.error);
const showPassword = ref(false);

const form = useForm({
    email: '',
    password: '',
});

const submit = () => {
    form.post('/admin/login', {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <Head title="Đăng nhập Admin" />

    <div class="min-h-screen flex items-center justify-center bg-greige-100 px-4">
        <div class="w-full max-w-md bg-white border border-greige-200 p-8 shadow-sm">
            <div class="flex flex-col items-center text-center mb-8">
                <img :src="logoUrl" alt="Greige Studio" class="h-10 w-auto object-contain mb-2" />
                <p class="text-xs uppercase tracking-[0.18em] text-greige-500">Admin Panel</p>
            </div>

            <div
                v-if="flashError"
                class="mb-5 px-3.5 py-2.5 text-xs text-red-700 bg-red-50 border border-red-200 rounded"
                role="alert"
            >
                {{ flashError }}
            </div>

            <form @submit.prevent="submit" class="space-y-5">
                <div>
                    <label for="email" class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1.5">
                        Email
                    </label>
                    <input
                        id="email"
                        v-model="form.email"
                        type="email"
                        required
                        autofocus
                        autocomplete="email"
                        class="w-full px-3.5 py-2.5 text-sm border border-greige-300 focus:outline-none focus:border-greige-600"
                    />
                    <p v-if="form.errors.email" class="mt-1 text-xs text-red-600">{{ form.errors.email }}</p>
                </div>

                <div>
                    <label for="password" class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1.5">
                        Mật khẩu
                    </label>
                    <div class="relative">
                        <input
                            id="password"
                            v-model="form.password"
                            :type="showPassword ? 'text' : 'password'"
                            required
                            autocomplete="current-password"
                            class="w-full pl-3.5 pr-10 py-2.5 text-sm border border-greige-300 focus:outline-none focus:border-greige-600"
                        />
                        <button
                            type="button"
                            @click="showPassword = !showPassword"
                            class="absolute inset-y-0 right-0 px-3 flex items-center text-greige-500 hover:text-greige-800 transition-colors"
                            :aria-label="showPassword ? 'Ẩn mật khẩu' : 'Hiện mật khẩu'"
                        >
                            <svg v-if="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                        </button>
                    </div>
                    <p v-if="form.errors.password" class="mt-1 text-xs text-red-600">{{ form.errors.password }}</p>
                </div>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="w-full py-2.5 px-4 bg-greige-600 hover:bg-greige-700 text-white text-xs font-medium uppercase tracking-[0.15em] transition-colors disabled:opacity-50"
                >
                    {{ form.processing ? 'Đang đăng nhập...' : 'Đăng nhập' }}
                </button>
            </form>
        </div>
    </div>
</template>
