<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import PageMetaBannerForm from '@/Components/Admin/PageMetaBannerForm.vue';
import { useConfirm } from '@/composables/useConfirm';

const { askConfirm } = useConfirm();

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

// FAQ Modal (Create & Edit)
const faqModalOpen = ref(false);
const editingId = ref(null);

const faqForm = useForm({
    question: '',
    answer: '',
    sort_order: 1,
    is_active: true,
});

const openCreateModal = () => {
    editingId.value = null;
    faqForm.reset();
    faqForm.clearErrors();
    faqForm.question = '';
    faqForm.answer = '';
    faqForm.sort_order = (props.faqs?.length || 0) + 1;
    faqForm.is_active = true;
    faqModalOpen.value = true;
};

const openEditModal = (faq) => {
    editingId.value = faq.id;
    faqForm.clearErrors();
    faqForm.question = faq.question || '';
    faqForm.answer = faq.answer || '';
    faqForm.sort_order = faq.sort_order;
    faqForm.is_active = Boolean(faq.is_active);
    faqModalOpen.value = true;
};

const closeModal = () => {
    faqModalOpen.value = false;
    editingId.value = null;
};

const submitFaqModal = () => {
    if (editingId.value) {
        faqForm.put(`/admin/faqs/${editingId.value}`, {
            preserveScroll: true,
            onSuccess: () => closeModal(),
        });
    } else {
        faqForm.post('/admin/faqs', {
            preserveScroll: true,
            onSuccess: () => closeModal(),
        });
    }
};

const faqSubmitLabel = computed(() => {
    if (faqForm.processing) return 'Đang lưu...';
    return editingId.value ? 'Lưu thay đổi' : 'Thêm câu hỏi';
});

const deleteFaq = async (id) => {
    const confirmed = await askConfirm('Xóa câu hỏi này?');
    if (!confirmed) return;
    router.delete(`/admin/faqs/${id}`, { preserveScroll: true });
};

const onKeydown = (e) => {
    if (e.key === 'Escape' && faqModalOpen.value) {
        closeModal();
    }
};

onMounted(() => document.addEventListener('keydown', onKeydown));
onBeforeUnmount(() => document.removeEventListener('keydown', onKeydown));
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
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                                Closing Statement
                            </label>
                            <textarea v-model="pageForm.sections.closing_statement" rows="2"
                                class="w-full px-3 py-2 text-sm border border-greige-300" />
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                                CTA Button Label
                            </label>
                            <input v-model="pageForm.sections.closing_cta_label" type="text"
                                class="w-full px-3 py-2 text-sm border border-greige-300" />
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                                CTA Button URL
                            </label>
                            <input v-model="pageForm.sections.closing_cta_url" type="text"
                                class="w-full px-3 py-2 text-sm border border-greige-300" />
                        </div>
                    </div>
                    <div class="pt-4 border-t border-greige-200 flex justify-end">
                        <button type="submit" :disabled="pageForm.processing"
                            class="px-6 py-2.5 bg-greige-600 hover:bg-greige-700 text-white text-xs font-medium uppercase tracking-wider disabled:opacity-50">
                            {{ pageForm.processing ? 'Đang lưu...' : 'Lưu' }}
                        </button>
                    </div>
                </div>
            </form>

            <!-- FAQ Items Grid Management -->
            <div class="bg-white border border-greige-200 p-6 space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-greige-200 pb-4">
                    <h2 class="text-lg font-medium text-greige-800">Danh sách Câu hỏi (FAQ)</h2>
                    <button
                        type="button"
                        @click="openCreateModal"
                        class="inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-greige-600 hover:bg-greige-700 text-white text-xs font-medium uppercase tracking-wider rounded transition-colors shrink-0"
                    >
                        <span>+ Thêm câu hỏi mới</span>
                    </button>
                </div>

                <div v-if="faqs.length === 0"
                    class="py-12 text-center border border-dashed border-greige-300 bg-greige-50/50">
                    <p class="text-sm text-greige-500">Chưa có câu hỏi FAQ nào.</p>
                    <button type="button" @click="openCreateModal"
                        class="mt-3 px-4 py-2 bg-greige-600 text-white text-xs font-medium uppercase tracking-wider rounded">
                        + Thêm câu hỏi đầu tiên
                    </button>
                </div>

                <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    <div
                        v-for="faq in faqs"
                        :key="faq.id"
                        class="border border-greige-200 bg-white rounded-md p-5 flex flex-col justify-between space-y-4 hover:border-greige-400 transition-colors"
                    >
                        <div class="space-y-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="px-2 py-0.5 text-[11px] font-medium bg-greige-100 text-greige-800 rounded">
                                    #{{ faq.sort_order }}
                                </span>
                                <span :class="[
                                    'px-2.5 py-0.5 text-[10px] font-medium uppercase tracking-wider rounded',
                                    faq.is_active
                                        ? 'bg-greige-600/95 text-greige-50'
                                        : 'bg-greige-200/95 text-greige-700 border border-greige-300',
                                ]">
                                    {{ faq.is_active ? 'Hiển thị' : 'Đang ẩn' }}
                                </span>
                            </div>

                            <div>
                                <h3 class="font-medium text-sm text-greige-800 leading-snug line-clamp-2">{{ faq.question }}</h3>
                                <p class="text-xs text-greige-600 mt-2 leading-relaxed line-clamp-3">{{ faq.answer }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 pt-3 border-t border-greige-100">
                            <button
                                type="button"
                                @click="openEditModal(faq)"
                                class="flex-1 py-1.5 text-xs font-medium text-greige-700 border border-greige-300 rounded hover:bg-greige-50 transition-colors"
                            >
                                Chỉnh sửa
                            </button>
                            <button
                                type="button"
                                @click="deleteFaq(faq.id)"
                                class="px-3 py-1.5 text-xs font-medium text-red-700 border border-red-200 rounded hover:bg-red-50 transition-colors"
                            >
                                Xóa
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Popup Modal: Add / Edit FAQ -->
        <div
            v-if="faqModalOpen"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-greige-900/50 backdrop-blur-sm"
            @click.self="closeModal"
        >
            <div class="bg-white border border-greige-200 rounded-md shadow-xl w-full max-w-xl max-h-[90vh] flex flex-col overflow-hidden">
                <div class="px-6 py-4 border-b border-greige-200 flex items-center justify-between shrink-0">
                    <h3 class="text-lg font-medium text-greige-800">
                        {{ editingId ? 'Chỉnh sửa câu hỏi FAQ' : 'Thêm câu hỏi FAQ mới' }}
                    </h3>
                    <button
                        type="button"
                        @click="closeModal"
                        class="text-greige-400 hover:text-greige-800 text-2xl leading-none"
                        aria-label="Đóng"
                    >
                        &times;
                    </button>
                </div>

                <form @submit.prevent="submitFaqModal" class="p-6 overflow-y-auto space-y-4">
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                            Câu hỏi *
                        </label>
                        <input
                            v-model="faqForm.question"
                            type="text"
                            required
                            placeholder="Nhập câu hỏi..."
                            class="w-full px-3 py-2 text-sm border border-greige-300 rounded focus:outline-none focus:border-greige-600"
                        />
                        <p v-if="faqForm.errors.question" class="text-xs text-red-600 mt-1">{{ faqForm.errors.question }}</p>
                    </div>

                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                            Câu trả lời *
                        </label>
                        <textarea
                            v-model="faqForm.answer"
                            rows="4"
                            required
                            placeholder="Nhập nội dung trả lời..."
                            class="w-full px-3 py-2 text-sm border border-greige-300 rounded focus:outline-none focus:border-greige-600"
                        />
                        <p v-if="faqForm.errors.answer" class="text-xs text-red-600 mt-1">{{ faqForm.errors.answer }}</p>
                    </div>

                    <div class="grid grid-cols-2 gap-4 items-end">
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                                Thứ tự
                            </label>
                            <input
                                v-model.number="faqForm.sort_order"
                                type="number"
                                min="0"
                                class="w-full px-3 py-2 text-sm border border-greige-300 rounded focus:outline-none focus:border-greige-600"
                            />
                        </div>

                        <label class="flex items-center gap-2 text-xs font-medium text-greige-700 pb-2.5 cursor-pointer">
                            <input v-model="faqForm.is_active" type="checkbox" class="rounded border-greige-300 text-greige-600" />
                            Hiển thị trên web
                        </label>
                    </div>

                    <div class="pt-4 border-t border-greige-200 flex items-center justify-end gap-2">
                        <button
                            type="button"
                            @click="closeModal"
                            class="px-4 py-2 text-xs font-medium border border-greige-300 rounded text-greige-700 hover:bg-greige-50"
                        >
                            Hủy
                        </button>
                        <button
                            type="submit"
                            :disabled="faqForm.processing"
                            class="px-5 py-2 bg-greige-600 hover:bg-greige-700 text-white text-xs font-medium uppercase tracking-wider rounded disabled:opacity-50"
                        >
                            {{ faqSubmitLabel }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>
