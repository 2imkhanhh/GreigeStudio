<script setup>
import { ref } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import PageMetaBannerForm from '@/Components/Admin/PageMetaBannerForm.vue';

const props = defineProps({
    page: Object,
    policies: Array,
});

const sec = props.page.sections || {};

const pageForm = useForm({
    meta_title: props.page.meta_title || '',
    meta_description: props.page.meta_description || '',
    banner_eyebrow: props.page.banner_eyebrow || '',
    banner_title: props.page.banner_title || '',
    banner_image: props.page.banner_image || '',
    banner_image_file: null,
    sections: {
        intro_text: sec.intro_text || '',
        closing_statement: sec.closing_statement || '',
    },
});

const savePage = () => {
    pageForm
        .transform((data) => ({ ...data, _method: 'put' }))
        .post('/admin/pages/policy', {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => (pageForm.banner_image_file = null),
        });
};

const newPolicyForm = useForm({
    title: '',
    paragraphs_text: '',
    sort_order: (props.policies?.length || 0) + 1,
    is_active: true,
});

const addPolicy = () => {
    newPolicyForm.post('/admin/policies', {
        preserveScroll: true,
        onSuccess: () => newPolicyForm.reset('title', 'paragraphs_text'),
    });
};

const editingId = ref(null);
const editPolicyForm = useForm({ title: '', paragraphs_text: '', sort_order: 1, is_active: true });

const startEdit = (p) => {
    editingId.value = p.id;
    editPolicyForm.title = p.title;
    editPolicyForm.paragraphs_text = (p.paragraphs || []).join('\n\n');
    editPolicyForm.sort_order = p.sort_order;
    editPolicyForm.is_active = p.is_active;
};

const saveEdit = (id) => {
    editPolicyForm.put(`/admin/policies/${id}`, {
        preserveScroll: true,
        onSuccess: () => (editingId.value = null),
    });
};

const deletePolicy = (id) => {
    if (!confirm('Xóa điều khoản Policy này?')) return;
    router.delete(`/admin/policies/${id}`, { preserveScroll: true });
};
</script>

<template>
    <Head title="Chỉnh sửa Trang Policy" />

    <AdminLayout>
        <template #header>
            <h1 class="text-xl font-medium text-greige-800">Trang Policy</h1>
        </template>

        <div class="space-y-8">
            <form @submit.prevent="savePage" class="space-y-6">
                <PageMetaBannerForm :form="pageForm" :banner-preview-url="page.banner_image_url" />

                <div class="bg-white border border-greige-200 p-6 space-y-4">
                    <h2 class="text-lg font-medium text-greige-800 border-b border-greige-200 pb-3">Intro & Closing Statement</h2>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Đoạn mở đầu (Intro)</label>
                        <textarea v-model="pageForm.sections.intro_text" rows="2" class="w-full px-3 py-2 text-sm border border-greige-300" />
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Closing Statement</label>
                        <input v-model="pageForm.sections.closing_statement" type="text" class="w-full px-3 py-2 text-sm border border-greige-300" />
                    </div>
                    <div class="pt-4 border-t border-greige-200 flex justify-end">
                        <button type="submit" :disabled="pageForm.processing" class="px-6 py-2.5 bg-greige-600 text-white text-xs font-medium uppercase tracking-wider">
                            Lưu thông tin Trang Policy
                        </button>
                    </div>
                </div>
            </form>

            <!-- Policy Items CRUD -->
            <div class="bg-white border border-greige-200 p-6 space-y-5">
                <h2 class="text-lg font-medium text-greige-800 border-b border-greige-200 pb-3">Danh sách Điều khoản Chính sách</h2>

                <div class="divide-y divide-greige-200">
                    <div v-for="p in policies" :key="p.id" class="py-4">
                        <div v-if="editingId === p.id" class="space-y-3">
                            <input v-model="editPolicyForm.title" type="text" class="w-full px-3 py-2 text-sm border border-greige-300" />
                            <textarea v-model="editPolicyForm.paragraphs_text" rows="4" placeholder="Xuống dòng để tách đoạn..." class="w-full px-3 py-2 text-sm border border-greige-300" />
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div class="flex items-center gap-4 text-xs">
                                    <label class="flex items-center gap-1">Thứ tự: <input v-model.number="editPolicyForm.sort_order" type="number" class="w-16 px-2 py-1 border border-greige-300" /></label>
                                    <label class="flex items-center gap-1"><input v-model="editPolicyForm.is_active" type="checkbox" /> Hiển thị</label>
                                </div>
                                <div class="flex gap-2">
                                    <button type="button" @click="saveEdit(p.id)" class="px-4 py-1.5 bg-greige-600 text-white text-xs rounded">Lưu</button>
                                    <button type="button" @click="editingId = null" class="px-4 py-1.5 border text-xs rounded">Hủy</button>
                                </div>
                            </div>
                        </div>

                        <div v-else class="flex items-start justify-between gap-4">
                            <div class="space-y-1">
                                <h3 class="font-medium text-sm text-greige-800">
                                    #{{ p.sort_order }} · {{ p.title }}
                                    <span v-if="!p.is_active" class="ml-2 text-[10px] px-2 py-0.5 bg-red-50 text-red-700 rounded">Đang ẩn</span>
                                </h3>
                                <p v-for="(para, idx) in p.paragraphs" :key="idx" class="text-xs text-greige-600">{{ para }}</p>
                            </div>
                            <div class="flex gap-2 shrink-0">
                                <button type="button" @click="startEdit(p)" class="px-3 py-1 text-xs border border-greige-300">Sửa</button>
                                <button type="button" @click="deletePolicy(p.id)" class="px-3 py-1 text-xs border border-red-200 text-red-700">Xóa</button>
                            </div>
                        </div>
                    </div>
                </div>

                <form @submit.prevent="addPolicy" class="border-t border-greige-200 pt-5 space-y-3">
                    <h3 class="text-base font-medium">Thêm điều khoản mới</h3>
                    <input v-model="newPolicyForm.title" type="text" required placeholder="Tiêu đề điều khoản..." class="w-full px-3 py-2 text-sm border border-greige-300" />
                    <textarea v-model="newPolicyForm.paragraphs_text" rows="3" required placeholder="Nội dung (xuống dòng để tách đoạn)..." class="w-full px-3 py-2 text-sm border border-greige-300" />
                    <button type="submit" class="px-5 py-2 bg-greige-600 text-white text-xs font-medium uppercase tracking-wider">Thêm Policy</button>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>

