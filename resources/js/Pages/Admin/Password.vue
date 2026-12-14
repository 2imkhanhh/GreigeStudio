<script setup>
import { reactive } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const form = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

const visible = reactive({
    current: false,
    next: false,
    confirm: false,
});

const submit = () => {
    form.put('/admin/password', {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <Head title="Đổi mật khẩu" />

    <AdminLayout>
        <template #header>
            <h1 class="text-xl font-medium text-greige-800">Đổi mật khẩu</h1>
        </template>

        <div class="max-w-xl">
            <form @submit.prevent="submit" class="bg-white border border-greige-200 p-6 space-y-5">
                <div>
                    <label for="current_password" class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1.5">
                        Mật khẩu hiện tại
                    </label>
                    <div class="relative">
                        <input
                            id="current_password"
                            v-model="form.current_password"
                            :type="visible.current ? 'text' : 'password'"
                            required
                            autocomplete="current-password"
                            class="w-full pl-3.5 pr-10 py-2 text-sm border border-greige-300 focus:outline-none focus:border-greige-600"
                        />
                        <button
                            type="button"
                            @click="visible.current = !visible.current"
                            class="absolute inset-y-0 right-0 px-3 flex items-center text-greige-500 hover:text-greige-800 transition-colors"
                            :aria-label="visible.current ? 'Ẩn mật khẩu' : 'Hiện mật khẩu'"
                        >
                            <svg v-if="!visible.current" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                        </button>
                    </div>
                    <p v-if="form.errors.current_password" class="mt-1 text-xs text-red-600">{{ form.errors.current_password }}</p>
                </div>

                <div>
                    <label for="password" class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1.5">
                        Mật khẩu mới
                    </label>
                    <div class="relative">
                        <input
                            id="password"
                            v-model="form.password"
                            :type="visible.next ? 'text' : 'password'"
                            required
                            autocomplete="new-password"
                            class="w-full pl-3.5 pr-10 py-2 text-sm border border-greige-300 focus:outline-none focus:border-greige-600"
                        />
                        <button
                            type="button"
                            @click="visible.next = !visible.next"
                            class="absolute inset-y-0 right-0 px-3 flex items-center text-greige-500 hover:text-greige-800 transition-colors"
                            :aria-label="visible.next ? 'Ẩn mật khẩu' : 'Hiện mật khẩu'"
                        >
                            <svg v-if="!visible.next" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                        </button>
                    </div>
                    <p class="mt-1 text-[11px] text-greige-500">Tối thiểu 8 ký tự.</p>
                    <p v-if="form.errors.password" class="mt-1 text-xs text-red-600">{{ form.errors.password }}</p>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1.5">
                        Xác nhận mật khẩu mới
                    </label>
                    <div class="relative">
                        <input
                            id="password_confirmation"
                            v-model="form.password_confirmation"
                            :type="visible.confirm ? 'text' : 'password'"
                            required
                            autocomplete="new-password"
                            class="w-full pl-3.5 pr-10 py-2 text-sm border border-greige-300 focus:outline-none focus:border-greige-600"
                        />
                        <button
                            type="button"
                            @click="visible.confirm = !visible.confirm"
                            class="absolute inset-y-0 right-0 px-3 flex items-center text-greige-500 hover:text-greige-800 transition-colors"
                            :aria-label="visible.confirm ? 'Ẩn mật khẩu' : 'Hiện mật khẩu'"
                        >
                            <svg v-if="!visible.confirm" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="pt-2 flex justify-end">
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="px-6 py-2.5 bg-greige-600 hover:bg-greige-700 text-white text-xs font-medium uppercase tracking-wider disabled:opacity-50"
                    >
                        {{ form.processing ? 'Đang lưu...' : 'Lưu' }}
                    </button>
                </div>
            </form>
        </div>
    </AdminLayout>
</template>

