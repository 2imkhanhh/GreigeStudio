<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import PageMetaBannerForm from '@/Components/Admin/PageMetaBannerForm.vue';
import { useConfirm } from '@/composables/useConfirm';

const { askConfirm } = useConfirm();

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

// Policy Modal (Create & Edit)
const policyModalOpen = ref(false);
const editingId = ref(null);

const policyForm = useForm({
    title: '',
    paragraphs_text: '',
    sort_order: 1,
    is_active: true,
});

const openCreateModal = () => {
    editingId.value = null;
    policyForm.reset();
    policyForm.clearErrors();
    policyForm.title = '';
    policyForm.paragraphs_text = '';
    policyForm.sort_order = (props.policies?.length || 0) + 1;
    policyForm.is_active = true;
    policyModalOpen.value = true;
};

const openEditModal = (p) => {
    editingId.value = p.id;
    policyForm.clearErrors();
    policyForm.title = p.title || '';
    policyForm.paragraphs_text = (p.paragraphs || []).join('\n\n');
    policyForm.sort_order = p.sort_order;
    policyForm.is_active = Boolean(p.is_active);
    policyModalOpen.value = true;
};

const closeModal = () => {
    policyModalOpen.value = false;
    editingId.value = null;
};

const submitPolicyModal = () => {
    if (editingId.value) {
        policyForm.put(`/admin/policies/${editingId.value}`, {
            preserveScroll: true,
            onSuccess: () => closeModal(),
        });
    } else {
        policyForm.post('/admin/policies', {
            preserveScroll: true,
            onSuccess: () => closeModal(),
        });
    }
};

const policySubmitLabel = computed(() => {
    if (policyForm.processing) return 'Đang lưu...';
    return editingId.value ? 'Lưu thay đổi' : 'Thêm điều khoản';
});

const deletePolicy = async (id) => {
    const confirmed = await askConfirm('Xóa điều khoản Policy này?');
    if (!confirmed) return;
    router.delete(`/admin/policies/${id}`, { preserveScroll: true });
};

const onKeydown = (e) => {
    if (e.key === 'Escape' && policyModalOpen.value) {
        closeModal();
    }
};

onMounted(() => document.addEventListener('keydown', onKeydown));
onBeforeUnmount(() => document.removeEventListener('keydown', onKeydown));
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
                        <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                            Đoạn mở đầu (Intro)
                        </label>
                        <textarea v-model="pageForm.sections.intro_text" rows="2"
                            class="w-full px-3 py-2 text-sm border border-greige-300" />
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                            Closing Statement
                        </label>
                        <input v-model="pageForm.sections.closing_statement" type="text"
                            class="w-full px-3 py-2 text-sm border border-greige-300" />
                    </div>
                    <div class="pt-4 border-t border-greige-200 flex justify-end">
                        <button type="submit" :disabled="pageForm.processing"
                            class="px-6 py-2.5 bg-greige-600 hover:bg-greige-700 text-white text-xs font-medium uppercase tracking-wider disabled:opacity-50">
                            {{ pageForm.processing ? 'Đang lưu...' : 'Lưu' }}
                        </button>
                    </div>
                </div>
            </form>

            <!-- Policy Items Grid Management -->
            <div class="bg-white border border-greige-200 p-6 space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-greige-200 pb-4">
                    <h2 class="text-lg font-medium text-greige-800">Danh sách Điều khoản Chính sách</h2>
                    <button
                        type="button"
                        @click="openCreateModal"
                        class="inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-greige-600 hover:bg-greige-700 text-white text-xs font-medium uppercase tracking-wider rounded transition-colors shrink-0"
                    >
                        <span>+ Thêm điều khoản mới</span>
                    </button>
                </div>

                <div v-if="policies.length === 0"
                    class="py-12 text-center border border-dashed border-greige-300 bg-greige-50/50">
                    <p class="text-sm text-greige-500">Chưa có điều khoản chính sách nào.</p>
                    <button type="button" @click="openCreateModal"
                        class="mt-3 px-4 py-2 bg-greige-600 text-white text-xs font-medium uppercase tracking-wider rounded">
                        + Thêm điều khoản đầu tiên
                    </button>
                </div>

                <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    <div
                        v-for="p in policies"
                        :key="p.id"
                        class="border border-greige-200 bg-white rounded-md p-5 flex flex-col justify-between space-y-4 hover:border-greige-400 transition-colors"
                    >
                        <div class="space-y-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="px-2 py-0.5 text-[11px] font-medium bg-greige-100 text-greige-800 rounded">
                                    #{{ p.sort_order }}
                                </span>
                                <span :class="[
                                    'px-2.5 py-0.5 text-[10px] font-medium uppercase tracking-wider rounded',
                                    p.is_active
                                        ? 'bg-greige-600/95 text-greige-50'
                                        : 'bg-greige-200/95 text-greige-700 border border-greige-300',
                                ]">
                                    {{ p.is_active ? 'Hiển thị' : 'Đang ẩn' }}
                                </span>
                            </div>

                            <div class="space-y-1.5">
                                <h3 class="font-medium text-sm text-greige-800 leading-snug line-clamp-2">{{ p.title }}</h3>
                                <p v-for="(para, idx) in p.paragraphs" :key="idx"
                                    class="text-xs text-greige-600 leading-relaxed line-clamp-3">
                                    {{ para }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 pt-3 border-t border-greige-100">
                            <button
                                type="button"
                                @click="openEditModal(p)"
                                class="flex-1 py-1.5 text-xs font-medium text-greige-700 border border-greige-300 rounded hover:bg-greige-50 transition-colors"
                            >
                                Chỉnh sửa
                            </button>
                            <button
                                type="button"
                                @click="deletePolicy(p.id)"
                                class="px-3 py-1.5 text-xs font-medium text-red-700 border border-red-200 rounded hover:bg-red-50 transition-colors"
                            >
                                Xóa
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Popup Modal: Add / Edit Policy -->
        <div
            v-if="policyModalOpen"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-greige-900/50 backdrop-blur-sm"
            @click.self="closeModal"
        >
            <div class="bg-white border border-greige-200 rounded-md shadow-xl w-full max-w-xl max-h-[90vh] flex flex-col overflow-hidden">
                <div class="px-6 py-4 border-b border-greige-200 flex items-center justify-between shrink-0">
                    <h3 class="text-lg font-medium text-greige-800">
                        {{ editingId ? 'Chỉnh sửa điều khoản Policy' : 'Thêm điều khoản Policy mới' }}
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

                <form @submit.prevent="submitPolicyModal" class="p-6 overflow-y-auto space-y-4">
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                            Tiêu đề điều khoản *
                        </label>
                        <input
                            v-model="policyForm.title"
                            type="text"
                            required
                            placeholder="VD: Booking & Confirmation"
                            class="w-full px-3 py-2 text-sm border border-greige-300 rounded focus:outline-none focus:border-greige-600"
                        />
                        <p v-if="policyForm.errors.title" class="text-xs text-red-600 mt-1">{{ policyForm.errors.title }}</p>
                    </div>

                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                            Nội dung (xuống dòng để tách đoạn) *
                        </label>
                        <textarea
                            v-model="policyForm.paragraphs_text"
                            rows="5"
                            required
                            placeholder="Nhập nội dung chính sách..."
                            class="w-full px-3 py-2 text-sm border border-greige-300 rounded focus:outline-none focus:border-greige-600"
                        />
                        <p v-if="policyForm.errors.paragraphs_text" class="text-xs text-red-600 mt-1">
                            {{ policyForm.errors.paragraphs_text }}
                        </p>
                    </div>

                    <div class="grid grid-cols-2 gap-4 items-end">
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                                Thứ tự
                            </label>
                            <input
                                v-model.number="policyForm.sort_order"
                                type="number"
                                min="0"
                                class="w-full px-3 py-2 text-sm border border-greige-300 rounded focus:outline-none focus:border-greige-600"
                            />
                        </div>

                        <label class="flex items-center gap-2 text-xs font-medium text-greige-700 pb-2.5 cursor-pointer">
                            <input v-model="policyForm.is_active" type="checkbox" class="rounded border-greige-300 text-greige-600" />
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
                            :disabled="policyForm.processing"
                            class="px-5 py-2 bg-greige-600 hover:bg-greige-700 text-white text-xs font-medium uppercase tracking-wider rounded disabled:opacity-50"
                        >
                            {{ policySubmitLabel }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>
