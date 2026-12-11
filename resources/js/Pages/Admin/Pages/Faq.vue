<script setup>
import { ref } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import PageMetaBannerForm from '@/Components/Admin/PageMetaBannerForm.vue';

const props = defineProps({
    page: Object,
    faqs: Array,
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
        closing_statement: sec.closing_statement || '',
        closing_cta_label: sec.closing_cta_label || '',
        closing_cta_url: sec.closing_cta_url || '',
    },
});

const savePage = () => {
    pageForm
        .transform((data) => ({ ...data, _method: 'put' }))
        .post('/admin/pages/faq', {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => (pageForm.banner_image_file = null),
        });
};

const newFaqForm = useForm({
    question: '',
    answer: '',
    sort_order: (props.faqs?.length || 0) + 1,
    is_active: true,
});

const addFaq = () => {
    newFaqForm.post('/admin/faqs', {
        preserveScroll: true,
        onSuccess: () => newFaqForm.reset('question', 'answer'),
    });
};

const editingId = ref(null);
const editFaqForm = useForm({ question: '', answer: '', sort_order: 1, is_active: true });

const startEdit = (faq) => {
    editingId.value = faq.id;
    editFaqForm.question = faq.question;
    editFaqForm.answer = faq.answer;
    editFaqForm.sort_order = faq.sort_order;
    editFaqForm.is_active = faq.is_active;
};

const saveEdit = (id) => {
    editFaqForm.put(`/admin/faqs/${id}`, {
        preserveScroll: true,
        onSuccess: () => (editingId.value = null),
    });
};

const deleteFaq = (id) => {
    if (!confirm('Xóa câu hỏi này?')) return;
    router.delete(`/admin/faqs/${id}`, { preserveScroll: true });
};
</script>

<template>
    <Head title="Chỉnh sửa Trang FAQ" />

    <AdminLayout>
        <template #header>
            <h1 class="text-xl font-medium text-greige-800">Trang FAQ</h1>
        </template>

        <div class="space-y-8">
            <form @submit.prevent="savePage" class="space-y-6">
                <PageMetaBannerForm :form="pageForm" :banner-preview-url="page.banner_image_url" />

                <div class="bg-white border border-greige-200 p-6 space-y-4">
                    <h2 class="text-lg font-medium text-greige-800 border-b border-greige-200 pb-3">Closing Section</h2>
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Closing Statement</label>
                            <textarea v-model="pageForm.sections.closing_statement" rows="2" class="w-full px-3 py-2 text-sm border border-greige-300" />
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">CTA Button Label</label>
                            <input v-model="pageForm.sections.closing_cta_label" type="text" class="w-full px-3 py-2 text-sm border border-greige-300" />
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">CTA Button URL</label>
                            <input v-model="pageForm.sections.closing_cta_url" type="text" class="w-full px-3 py-2 text-sm border border-greige-300" />
                        </div>
                    </div>
                    <div class="pt-4 border-t border-greige-200 flex justify-end">
                        <button type="submit" :disabled="pageForm.processing" class="px-6 py-2.5 bg-greige-600 text-white text-xs font-medium uppercase tracking-wider">
                            Lưu thông tin Trang FAQ
                        </button>
                    </div>
                </div>
            </form>

            <!-- FAQ Items CRUD -->
            <div class="bg-white border border-greige-200 p-6 space-y-5">
                <h2 class="text-lg font-medium text-greige-800 border-b border-greige-200 pb-3">Danh sách Câu hỏi (FAQ)</h2>

                <div class="divide-y divide-greige-200">
                    <div v-for="faq in faqs" :key="faq.id" class="py-4">
                        <div v-if="editingId === faq.id" class="space-y-3">
                            <input v-model="editFaqForm.question" type="text" class="w-full px-3 py-2 text-sm border border-greige-300" />
                            <textarea v-model="editFaqForm.answer" rows="3" class="w-full px-3 py-2 text-sm border border-greige-300" />
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div class="flex items-center gap-4 text-xs">
                                    <label class="flex items-center gap-1">Thứ tự: <input v-model.number="editFaqForm.sort_order" type="number" class="w-16 px-2 py-1 border border-greige-300" /></label>
                                    <label class="flex items-center gap-1"><input v-model="editFaqForm.is_active" type="checkbox" /> Hiển thị</label>
                                </div>
                                <div class="flex gap-2">
                                    <button type="button" @click="saveEdit(faq.id)" class="px-4 py-1.5 bg-greige-600 text-white text-xs rounded">Lưu</button>
                                    <button type="button" @click="editingId = null" class="px-4 py-1.5 border text-xs rounded">Hủy</button>
                                </div>
                            </div>
                        </div>

                        <div v-else class="flex items-start justify-between gap-4">
                            <div>
                                <h3 class="font-medium text-sm text-greige-800">
                                    #{{ faq.sort_order }} · {{ faq.question }}
                                    <span v-if="!faq.is_active" class="ml-2 text-[10px] px-2 py-0.5 bg-red-50 text-red-700 rounded">Đang ẩn</span>
                                </h3>
                                <p class="text-xs text-greige-600 mt-1">{{ faq.answer }}</p>
                            </div>
                            <div class="flex gap-2 shrink-0">
                                <button type="button" @click="startEdit(faq)" class="px-3 py-1 text-xs border border-greige-300">Sửa</button>
                                <button type="button" @click="deleteFaq(faq.id)" class="px-3 py-1 text-xs border border-red-200 text-red-700">Xóa</button>
                            </div>
                        </div>
                    </div>
                </div>

                <form @submit.prevent="addFaq" class="border-t border-greige-200 pt-5 space-y-3">
                    <h3 class="text-base font-medium">Thêm câu hỏi mới</h3>
                    <input v-model="newFaqForm.question" type="text" required placeholder="Câu hỏi..." class="w-full px-3 py-2 text-sm border border-greige-300" />
                    <textarea v-model="newFaqForm.answer" rows="3" required placeholder="Câu trả lời..." class="w-full px-3 py-2 text-sm border border-greige-300" />
                    <button type="submit" class="px-5 py-2 bg-greige-600 text-white text-xs font-medium uppercase tracking-wider">Thêm FAQ</button>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>

