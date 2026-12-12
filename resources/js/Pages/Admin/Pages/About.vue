<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import PageMetaBannerForm from '@/Components/Admin/PageMetaBannerForm.vue';
import ImageUploadField from '@/Components/Admin/ImageUploadField.vue';
import { useConfirm } from '@/composables/useConfirm';

const { askConfirm } = useConfirm();

const props = defineProps({
    page: Object,
    spreads: Array,
    pillars: Array,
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
        welcome_statement: sec.welcome_statement || '',
        pillars_eyebrow: sec.pillars_eyebrow || '',
        pillars_heading: sec.pillars_heading || '',
        signature_tagline: sec.signature_tagline || '',
        signature_brand: sec.signature_brand || '',
        signature_primary_label: sec.signature_primary_label || '',
        signature_primary_url: sec.signature_primary_url || '',
        signature_secondary_label: sec.signature_secondary_label || '',
        signature_secondary_url: sec.signature_secondary_url || '',
    },
});

const savePage = () => {
    pageForm
        .transform((data) => ({ ...data, _method: 'put' }))
        .post('/admin/pages/about', {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => (pageForm.banner_image_file = null),
        });
};

// Spreads Modal (Create & Edit)
const spreadModalOpen = ref(false);
const editingSpreadId = ref(null);
const spreadPreviewUrl = ref('');

const spreadForm = useForm({
    alt_text: '',
    image_position: 'left',
    paragraphs_text: '',
    image_path: '',
    image_file: null,
    sort_order: 1,
    is_active: true,
});

const openCreateSpreadModal = () => {
    editingSpreadId.value = null;
    spreadPreviewUrl.value = '';
    spreadForm.reset();
    spreadForm.clearErrors();
    spreadForm.alt_text = '';
    spreadForm.image_position = 'left';
    spreadForm.paragraphs_text = '';
    spreadForm.image_path = '';
    spreadForm.image_file = null;
    spreadForm.sort_order = (props.spreads?.length || 0) + 1;
    spreadForm.is_active = true;
    spreadModalOpen.value = true;
};

const openEditSpreadModal = (s) => {
    editingSpreadId.value = s.id;
    spreadPreviewUrl.value = s.image_url || '';
    spreadForm.clearErrors();
    spreadForm.alt_text = s.alt_text || '';
    spreadForm.image_position = s.image_position || 'left';
    spreadForm.paragraphs_text = (s.paragraphs || []).join('\n\n');
    spreadForm.image_path = s.image_path || '';
    spreadForm.image_file = null;
    spreadForm.sort_order = s.sort_order;
    spreadForm.is_active = Boolean(s.is_active);
    spreadModalOpen.value = true;
};

const closeSpreadModal = () => {
    spreadModalOpen.value = false;
    editingSpreadId.value = null;
    spreadForm.image_file = null;
};

const submitSpreadModal = () => {
    if (editingSpreadId.value) {
        spreadForm
            .transform((data) => ({ ...data, _method: 'put' }))
            .post(`/admin/about/spreads/${editingSpreadId.value}`, {
                forceFormData: true,
                preserveScroll: true,
                onSuccess: () => closeSpreadModal(),
            });
    } else {
        spreadForm
            .transform((data) => data)
            .post('/admin/about/spreads', {
                forceFormData: true,
                preserveScroll: true,
                onSuccess: () => closeSpreadModal(),
            });
    }
};

const spreadSubmitLabel = computed(() => {
    if (spreadForm.processing) return 'Đang lưu...';
    return editingSpreadId.value ? 'Lưu thay đổi' : 'Thêm khối câu chuyện';
});

const deleteSpread = async (id) => {
    const confirmed = await askConfirm('Xóa khối câu chuyện này?');
    if (!confirmed) return;
    router.delete(`/admin/about/spreads/${id}`, { preserveScroll: true });
};

// Pillars Modal (Create & Edit)
const pillarModalOpen = ref(false);
const editingPillarId = ref(null);

const pillarForm = useForm({
    number_label: '01',
    title: '',
    description: '',
    sort_order: 1,
    is_active: true,
});

const openCreatePillarModal = () => {
    editingPillarId.value = null;
    pillarForm.reset();
    pillarForm.clearErrors();
    const nextNum = (props.pillars?.length || 0) + 1;
    pillarForm.number_label = String(nextNum).padStart(2, '0');
    pillarForm.title = '';
    pillarForm.description = '';
    pillarForm.sort_order = nextNum;
    pillarForm.is_active = true;
    pillarModalOpen.value = true;
};

const openEditPillarModal = (p) => {
    editingPillarId.value = p.id;
    pillarForm.clearErrors();
    pillarForm.number_label = p.number_label || '';
    pillarForm.title = p.title || '';
    pillarForm.description = p.description || '';
    pillarForm.sort_order = p.sort_order;
    pillarForm.is_active = Boolean(p.is_active);
    pillarModalOpen.value = true;
};

const closePillarModal = () => {
    pillarModalOpen.value = false;
    editingPillarId.value = null;
};

const submitPillarModal = () => {
    if (editingPillarId.value) {
        pillarForm.put(`/admin/about/pillars/${editingPillarId.value}`, {
            preserveScroll: true,
            onSuccess: () => closePillarModal(),
        });
    } else {
        pillarForm.post('/admin/about/pillars', {
            preserveScroll: true,
            onSuccess: () => closePillarModal(),
        });
    }
};

const pillarSubmitLabel = computed(() => {
    if (pillarForm.processing) return 'Đang lưu...';
    return editingPillarId.value ? 'Lưu thay đổi' : 'Thêm giá trị';
});

const deletePillar = async (id) => {
    const confirmed = await askConfirm('Xóa giá trị cốt lõi này?');
    if (!confirmed) return;
    router.delete(`/admin/about/pillars/${id}`, { preserveScroll: true });
};

const onKeydown = (e) => {
    if (e.key !== 'Escape') return;
    if (spreadModalOpen.value) closeSpreadModal();
    if (pillarModalOpen.value) closePillarModal();
};

onMounted(() => document.addEventListener('keydown', onKeydown));
onBeforeUnmount(() => document.removeEventListener('keydown', onKeydown));
</script>

<template>

    <Head title="Chỉnh sửa Trang About Us" />

    <AdminLayout>
        <template #header>
            <h1 class="text-xl font-medium text-greige-800">Trang About Us</h1>
        </template>

        <div class="space-y-8">
            <form @submit.prevent="savePage" class="space-y-6">
                <PageMetaBannerForm :form="pageForm" :banner-preview-url="page.banner_image_url" />

                <div class="bg-white border border-greige-200 p-6 space-y-4">
                    <h2 class="text-lg font-medium text-greige-800 border-b border-greige-200 pb-3">
                        Welcome Statement, Pillars Header & Signature
                    </h2>
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                                Welcome Statement
                            </label>
                            <input v-model="pageForm.sections.welcome_statement" type="text"
                                class="w-full px-3 py-2 text-sm border border-greige-300" />
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                                Pillars Eyebrow
                            </label>
                            <input v-model="pageForm.sections.pillars_eyebrow" type="text"
                                class="w-full px-3 py-2 text-sm border border-greige-300" />
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                                Pillars Heading
                            </label>
                            <input v-model="pageForm.sections.pillars_heading" type="text"
                                class="w-full px-3 py-2 text-sm border border-greige-300" />
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                                Signature Tagline
                            </label>
                            <input v-model="pageForm.sections.signature_tagline" type="text"
                                class="w-full px-3 py-2 text-sm border border-greige-300" />
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                                Signature Brand
                            </label>
                            <input v-model="pageForm.sections.signature_brand" type="text"
                                class="w-full px-3 py-2 text-sm border border-greige-300" />
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                                Nút 1 (Label)
                            </label>
                            <input v-model="pageForm.sections.signature_primary_label" type="text"
                                class="w-full px-3 py-2 text-sm border border-greige-300" />
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                                Nút 1 (URL)
                            </label>
                            <input v-model="pageForm.sections.signature_primary_url" type="text"
                                class="w-full px-3 py-2 text-sm border border-greige-300" />
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                                Nút 2 (Label)
                            </label>
                            <input v-model="pageForm.sections.signature_secondary_label" type="text"
                                class="w-full px-3 py-2 text-sm border border-greige-300" />
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                                Nút 2 (URL)
                            </label>
                            <input v-model="pageForm.sections.signature_secondary_url" type="text"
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

            <!-- Editorial Spreads Grid Management -->
            <div class="bg-white border border-greige-200 p-6 space-y-6">
                <div
                    class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-greige-200 pb-4">
                    <h2 class="text-lg font-medium text-greige-800">Các khối câu chuyện</h2>
                    <button type="button" @click="openCreateSpreadModal"
                        class="inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-greige-600 hover:bg-greige-700 text-white text-xs font-medium uppercase tracking-wider rounded transition-colors shrink-0">
                        <span>+ Thêm khối mới</span>
                    </button>
                </div>

                <div v-if="spreads.length === 0"
                    class="py-12 text-center border border-dashed border-greige-300 bg-greige-50/50">
                    <p class="text-sm text-greige-500">Chưa có khối câu chuyện nào.</p>
                    <button type="button" @click="openCreateSpreadModal"
                        class="mt-3 px-4 py-2 bg-greige-600 text-white text-xs font-medium uppercase tracking-wider rounded">
                        + Thêm khối đầu tiên
                    </button>
                </div>

                <div v-else class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div v-for="s in spreads" :key="s.id"
                        class="border border-greige-200 bg-white rounded-md overflow-hidden flex flex-col hover:border-greige-400 transition-colors">
                        <div class="relative aspect-[16/10] bg-greige-100 overflow-hidden">
                            <img :src="s.image_url" :alt="s.alt_text" class="w-full h-full object-cover" />
                            <div class="absolute top-2.5 left-2.5">
                                <span
                                    class="px-2 py-0.5 text-[11px] font-medium bg-white/95 text-greige-800 rounded shadow-sm">
                                    #{{ s.sort_order }} · Ảnh bên {{ s.image_position === 'right' ? 'phải' : 'trái' }}
                                </span>
                            </div>
                            <div class="absolute top-2.5 right-2.5">
                                <span :class="[
                                    'px-2.5 py-0.5 text-[10px] font-medium uppercase tracking-wider rounded shadow-sm backdrop-blur-sm',
                                    s.is_active
                                        ? 'bg-greige-600/95 text-greige-50'
                                        : 'bg-greige-200/95 text-greige-700 border border-greige-300',
                                ]">
                                    {{ s.is_active ? 'Hiển thị' : 'Đang ẩn' }}
                                </span>
                            </div>
                        </div>

                        <div class="p-4 flex-1 flex flex-col justify-between space-y-3">
                            <div class="space-y-1.5">
                                <p v-for="(p, i) in s.paragraphs" :key="i" class="text-xs text-greige-700 line-clamp-2">
                                    {{ p }}
                                </p>
                                <p v-if="s.alt_text" class="text-[11px] text-greige-400 pt-1 line-clamp-1">
                                    {{ s.alt_text }}
                                </p>
                            </div>

                            <div class="flex items-center gap-2 pt-3 border-t border-greige-100">
                                <button type="button" @click="openEditSpreadModal(s)"
                                    class="flex-1 py-1.5 text-xs font-medium text-greige-700 border border-greige-300 rounded hover:bg-greige-50 transition-colors">
                                    Chỉnh sửa
                                </button>
                                <button type="button" @click="deleteSpread(s.id)"
                                    class="px-3 py-1.5 text-xs font-medium text-red-700 border border-red-200 rounded hover:bg-red-50 transition-colors">
                                    Xóa
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pillars Grid Management -->
            <div class="bg-white border border-greige-200 p-6 space-y-6">
                <div
                    class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-greige-200 pb-4">
                    <h2 class="text-lg font-medium text-greige-800">Giá trị cốt lõi</h2>
                    <button type="button" @click="openCreatePillarModal"
                        class="inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-greige-600 hover:bg-greige-700 text-white text-xs font-medium uppercase tracking-wider rounded transition-colors shrink-0">
                        <span>+ Thêm giá trị mới</span>
                    </button>
                </div>

                <div v-if="pillars.length === 0"
                    class="py-10 text-center border border-dashed border-greige-300 bg-greige-50/50">
                    <p class="text-sm text-greige-500">Chưa có giá trị cốt lõi nào.</p>
                </div>

                <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    <div v-for="p in pillars" :key="p.id"
                        class="border border-greige-200 bg-white rounded-md p-5 flex flex-col justify-between space-y-4 hover:border-greige-400 transition-colors">
                        <div class="space-y-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="px-2.5 py-0.5 text-xs font-medium bg-greige-100 text-greige-800 rounded">
                                    {{ p.number_label }}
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

                            <div>
                                <h3 class="font-medium text-base text-greige-800">{{ p.title }}</h3>
                                <p class="text-xs text-greige-600 mt-1 leading-relaxed">{{ p.description }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 pt-3 border-t border-greige-100">
                            <button type="button" @click="openEditPillarModal(p)"
                                class="flex-1 py-1.5 text-xs font-medium text-greige-700 border border-greige-300 rounded hover:bg-greige-50 transition-colors">
                                Chỉnh sửa
                            </button>
                            <button type="button" @click="deletePillar(p.id)"
                                class="px-3 py-1.5 text-xs font-medium text-red-700 border border-red-200 rounded hover:bg-red-50 transition-colors">
                                Xóa
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Popup Modal: Add / Edit Editorial Spread -->
        <div v-if="spreadModalOpen"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-greige-900/50 backdrop-blur-sm"
            @click.self="closeSpreadModal">
            <div
                class="bg-white border border-greige-200 rounded-md shadow-xl w-full max-w-2xl max-h-[90vh] flex flex-col overflow-hidden">
                <div class="px-6 py-4 border-b border-greige-200 flex items-center justify-between shrink-0">
                    <h3 class="text-lg font-medium text-greige-800">
                        {{ editingSpreadId ? 'Chỉnh sửa khối câu chuyện' : 'Thêm khối câu chuyện mới' }}
                    </h3>
                    <button type="button" @click="closeSpreadModal"
                        class="text-greige-400 hover:text-greige-800 text-2xl leading-none" aria-label="Đóng">
                        &times;
                    </button>
                </div>

                <form @submit.prevent="submitSpreadModal" class="p-6 overflow-y-auto space-y-4">
                    <div class="grid sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                                Vị trí ảnh
                            </label>
                            <select v-model="spreadForm.image_position"
                                class="w-full px-3 py-2 text-sm border border-greige-300 rounded bg-white focus:outline-none focus:border-greige-600">
                                <option value="left">Ảnh bên trái</option>
                                <option value="right">Ảnh bên phải</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                                Thứ tự
                            </label>
                            <input v-model.number="spreadForm.sort_order" type="number" min="0"
                                class="w-full px-3 py-2 text-sm border border-greige-300 rounded focus:outline-none focus:border-greige-600" />
                        </div>

                        <label
                            class="flex items-center gap-2 text-xs font-medium text-greige-700 sm:pt-6 cursor-pointer">
                            <input v-model="spreadForm.is_active" type="checkbox"
                                class="rounded border-greige-300 text-greige-600" />
                            Hiển thị trên web
                        </label>
                    </div>

                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                            Các đoạn văn *
                        </label>
                        <textarea v-model="spreadForm.paragraphs_text" rows="4" required
                            placeholder="Nhập nội dung đoạn văn (xuống dòng để tách đoạn)..."
                            class="w-full px-3 py-2 text-sm border border-greige-300 rounded focus:outline-none focus:border-greige-600" />
                        <p v-if="spreadForm.errors.paragraphs_text" class="text-xs text-red-600 mt-1">
                            {{ spreadForm.errors.paragraphs_text }}
                        </p>
                    </div>

                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                            Alt text (Mô tả ảnh cho SEO)
                        </label>
                        <input v-model="spreadForm.alt_text" type="text" placeholder="Mô tả nội dung bức ảnh..."
                            class="w-full px-3 py-2 text-sm border border-greige-300 rounded focus:outline-none focus:border-greige-600" />
                    </div>

                    <ImageUploadField label="Ảnh câu chuyện" v-model="spreadForm.image_path"
                        :preview-url="spreadPreviewUrl" :file="spreadForm.image_file"
                        @update:file="(f) => (spreadForm.image_file = f)"
                        :error="spreadForm.errors.image_file || spreadForm.errors.image_path" />

                    <div class="pt-4 border-t border-greige-200 flex items-center justify-end gap-2">
                        <button type="button" @click="closeSpreadModal"
                            class="px-4 py-2 text-xs font-medium border border-greige-300 rounded text-greige-700 hover:bg-greige-50">
                            Hủy
                        </button>
                        <button type="submit" :disabled="spreadForm.processing"
                            class="px-5 py-2 bg-greige-600 hover:bg-greige-700 text-white text-xs font-medium uppercase tracking-wider rounded disabled:opacity-50">
                            {{ spreadSubmitLabel }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Popup Modal: Add / Edit Pillar -->
        <div v-if="pillarModalOpen"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-greige-900/50 backdrop-blur-sm"
            @click.self="closePillarModal">
            <div
                class="bg-white border border-greige-200 rounded-md shadow-xl w-full max-w-lg max-h-[90vh] flex flex-col overflow-hidden">
                <div class="px-6 py-4 border-b border-greige-200 flex items-center justify-between shrink-0">
                    <h3 class="text-lg font-medium text-greige-800">
                        {{ editingPillarId ? 'Chỉnh sửa giá trị cốt lõi' : 'Thêm giá trị cốt lõi mới' }}
                    </h3>
                    <button type="button" @click="closePillarModal"
                        class="text-greige-400 hover:text-greige-800 text-2xl leading-none" aria-label="Đóng">
                        &times;
                    </button>
                </div>

                <form @submit.prevent="submitPillarModal" class="p-6 overflow-y-auto space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                                Số hiển thị *
                            </label>
                            <input v-model="pillarForm.number_label" type="text" required placeholder="01"
                                class="w-full px-3 py-2 text-sm border border-greige-300 rounded focus:outline-none focus:border-greige-600" />
                            <p v-if="pillarForm.errors.number_label" class="text-xs text-red-600 mt-1">
                                {{ pillarForm.errors.number_label }}
                            </p>
                        </div>

                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                                Thứ tự sắp xếp
                            </label>
                            <input v-model.number="pillarForm.sort_order" type="number" min="0"
                                class="w-full px-3 py-2 text-sm border border-greige-300 rounded focus:outline-none focus:border-greige-600" />
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                            Tiêu đề *
                        </label>
                        <input v-model="pillarForm.title" type="text" required placeholder="VD: Care"
                            class="w-full px-3 py-2 text-sm border border-greige-300 rounded focus:outline-none focus:border-greige-600" />
                        <p v-if="pillarForm.errors.title" class="text-xs text-red-600 mt-1">
                            {{ pillarForm.errors.title }}
                        </p>
                    </div>

                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                            Mô tả ngắn *
                        </label>
                        <textarea v-model="pillarForm.description" rows="3" required
                            placeholder="Mô tả giá trị cốt lõi..."
                            class="w-full px-3 py-2 text-sm border border-greige-300 rounded focus:outline-none focus:border-greige-600" />
                        <p v-if="pillarForm.errors.description" class="text-xs text-red-600 mt-1">
                            {{ pillarForm.errors.description }}
                        </p>
                    </div>

                    <label class="flex items-center gap-2 text-xs font-medium text-greige-700 cursor-pointer">
                        <input v-model="pillarForm.is_active" type="checkbox"
                            class="rounded border-greige-300 text-greige-600" />
                        Hiển thị trên web
                    </label>

                    <div class="pt-4 border-t border-greige-200 flex items-center justify-end gap-2">
                        <button type="button" @click="closePillarModal"
                            class="px-4 py-2 text-xs font-medium border border-greige-300 rounded text-greige-700 hover:bg-greige-50">
                            Hủy
                        </button>
                        <button type="submit" :disabled="pillarForm.processing"
                            class="px-5 py-2 bg-greige-600 hover:bg-greige-700 text-white text-xs font-medium uppercase tracking-wider rounded disabled:opacity-50">
                            {{ pillarSubmitLabel }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>
