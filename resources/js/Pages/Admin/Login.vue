<script setup>
import { computed } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';

const page = usePage();
const logoUrl = computed(() => page.props.siteLogoUrl || '/storage/branding/logo2.svg');

const form = useForm({
    email: 'admin@greigestudio.com',
    password: '',
    remember: true,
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
                        class="w-full px-3.5 py-2.5 text-sm border border-greige-300 focus:outline-none focus:border-greige-600"
                    />
                    <p v-if="form.errors.email" class="mt-1 text-xs text-red-600">{{ form.errors.email }}</p>
                </div>

                <div>
                    <label for="password" class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1.5">
                        Mật khẩu
                    </label>
                    <input
                        id="password"
                        v-model="form.password"
                        type="password"
                        required
                        class="w-full px-3.5 py-2.5 text-sm border border-greige-300 focus:outline-none focus:border-greige-600"
                    />
                    <p v-if="form.errors.password" class="mt-1 text-xs text-red-600">{{ form.errors.password }}</p>
                </div>

                <label class="flex items-center gap-2 text-xs text-greige-600">
                    <input v-model="form.remember" type="checkbox" class="rounded border-greige-300 text-greige-600" />
                    Ghi nhớ đăng nhập
                </label>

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

