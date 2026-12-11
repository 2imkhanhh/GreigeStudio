<script setup>
import { ref } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

defineProps({
    mediaItems: Array,
});

const copiedId = ref(null);

const uploadForm = useForm({
    file: null,
    title: '',
    alt_text: '',
});

const fileInput = ref(null);

const submitUpload = () => {
    uploadForm.post('/admin/media', {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            uploadForm.reset();
            if (fileInput.value) fileInput.value.value = '';
        },
    });
};

const copyPath = async (item) => {
    await navigator.clipboard.writeText(item.file_path);
    copiedId.value = item.id;
    setTimeout(() => (copiedId.value = null), 2000);
};

const deleteMedia = (id) => {
    if (!confirm('Xóa ảnh này khỏi thư viện Storage?')) return;
    router.delete(`/admin/media/${id}`, { preserveScroll: true });
};
</script>

<template>
    <Head title="Thư viện Media (Storage)" />

    <AdminLayout>
        <template #header>
            <h1 class="text-xl font-medium text-greige-800">Thư viện Media (Storage)</h1>
        </template>

        <div class="space-y-8">
            <form @submit.prevent="submitUpload" class="bg-white border border-greige-200 p-6 space-y-4">
                <h2 class="text-lg font-medium text-greige-800">Tải ảnh mới lên Storage</h2>
                <div class="grid sm:grid-cols-3 gap-4">
                    <input
                        ref="fileInput"
                        type="file"
                        accept="image/jpeg,image/png,image/webp,image/svg+xml"
                        required
                        @change="(e) => (uploadForm.file = e.target.files?.[0] || null)"
                        class="text-xs text-greige-700 file:mr-3 file:py-2 file:px-3 file:border-0 file:bg-greige-600 file:text-white cursor-pointer"
                    />
                    <input v-model="uploadForm.title" type="text" placeholder="Tên gợi nhớ (tùy chọn)" class="px-3 py-2 text-sm border border-greige-300" />
                    <input v-model="uploadForm.alt_text" type="text" placeholder="Alt text (tùy chọn)" class="px-3 py-2 text-sm border border-greige-300" />
                </div>
                <p v-if="uploadForm.errors.file" class="text-xs text-red-600">{{ uploadForm.errors.file }}</p>
                <button type="submit" :disabled="uploadForm.processing" class="px-5 py-2 bg-greige-600 text-white text-xs font-medium uppercase tracking-wider">
                    {{ uploadForm.processing ? 'Đang tải lên...' : 'Tải lên Storage' }}
                </button>
            </form>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                <div v-for="item in mediaItems" :key="item.id" class="bg-white border border-greige-200 overflow-hidden flex flex-col">
                    <div class="aspect-[4/3] bg-greige-100 overflow-hidden">
                        <img :src="item.url" :alt="item.alt_text || item.title" class="w-full h-full object-cover" />
                    </div>
                    <div class="p-3 flex-1 flex flex-col justify-between space-y-2">
                        <div>
                            <p class="font-medium text-xs text-greige-800 truncate">{{ item.title || item.file_name }}</p>
                            <p class="text-[11px] text-greige-400 truncate">{{ item.file_path }}</p>
                        </div>
                        <div class="flex items-center justify-between gap-2 pt-2 border-t border-greige-100">
                            <button type="button" @click="copyPath(item)" class="text-[11px] font-medium text-greige-600 hover:underline">
                                {{ copiedId === item.id ? 'Đã copy!' : 'Copy path' }}
                            </button>
                            <button type="button" @click="deleteMedia(item.id)" class="text-[11px] text-red-600 hover:underline">
                                Xóa
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

