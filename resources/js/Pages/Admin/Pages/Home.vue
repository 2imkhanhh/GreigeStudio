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
    galleryItems: Array,
});

const sec = props.page.sections || {};

const pageForm = useForm({
    meta_title: props.page.meta_title || '',
    meta_description: props.page.meta_description || '',
    hero_bg_image_file: null,
    sections: {
        hero_location: sec.hero_location || '',
        hero_sr_title: sec.hero_sr_title || '',
        hero_tagline: sec.hero_tagline || '',
        hero_bg_image: sec.hero_bg_image || '',
        hero_primary_cta_label: sec.hero_primary_cta_label || '',
        hero_primary_cta_url: sec.hero_primary_cta_url || '',
        hero_secondary_cta_label: sec.hero_secondary_cta_label || '',
        hero_secondary_cta_url: sec.hero_secondary_cta_url || '',
        gallery_eyebrow: sec.gallery_eyebrow || '',
        gallery_heading: sec.gallery_heading || '',
        gallery_note: sec.gallery_note || '',
        visit_eyebrow: sec.visit_eyebrow || '',
        visit_heading: sec.visit_heading || '',
        visit_map_link_label: sec.visit_map_link_label || '',
    },
});

const savePage = () => {
    pageForm
        .transform((data) => ({ ...data, _method: 'put' }))
        .post('/admin/pages/home', {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => {
                pageForm.hero_bg_image_file = null;
            },
        });
};

// Gallery Modal (Create & Edit)
const modalOpen = ref(false);
const editingId = ref(null);
const modalPreviewUrl = ref('');

const galleryForm = useForm({
    title: '',
    lightbox_caption: '',
    alt_text: '',
    image_path: '',
    image_file: null,
    grid_slot: 3,
    sort_order: 1,
    is_active: true,
});

const gridSlotOptions = [
    { value: 1, label: 'Ô dọc lớn (5 cột)' },
    { value: 2, label: 'Ô ngang lớn (7 cột)' },
    { value: 3, label: 'Ô dọc 1/3 hàng (4 cột)' },
    { value: 6, label: 'Ô rộng toàn hàng (12 cột)' },
];

const normalizeGridSlot = (slot) => {
    const num = Number(slot);
    if (num === 4 || num === 5) return 3;
    return [1, 2, 3, 6].includes(num) ? num : 3;
};

const slotBadgeLabel = (slot) => {
    const normalized = normalizeGridSlot(slot);
    if (normalized === 1) return 'Ô dọc lớn';
    if (normalized === 2) return 'Ô ngang lớn';
    if (normalized === 6) return 'Toàn hàng';
    return 'Ô dọc 1/3 hàng';
};

const openCreateModal = () => {
    editingId.value = null;
    modalPreviewUrl.value = '';
    galleryForm.reset();
    galleryForm.clearErrors();
    galleryForm.title = '';
    galleryForm.lightbox_caption = '';
    galleryForm.alt_text = '';
    galleryForm.image_path = '';
    galleryForm.image_file = null;
    galleryForm.grid_slot = 3;
    galleryForm.sort_order = (props.galleryItems?.length || 0) + 1;
    galleryForm.is_active = true;
    modalOpen.value = true;
};

const openEditModal = (item) => {
    editingId.value = item.id;
    modalPreviewUrl.value = item.image_url || '';
    galleryForm.clearErrors();
    galleryForm.title = item.title;
    galleryForm.lightbox_caption = item.lightbox_caption || '';
    galleryForm.alt_text = item.alt_text || '';
    galleryForm.image_path = item.image_path || '';
    galleryForm.image_file = null;
    galleryForm.grid_slot = normalizeGridSlot(item.grid_slot);
    galleryForm.sort_order = item.sort_order;
    galleryForm.is_active = Boolean(item.is_active);
    modalOpen.value = true;
};

const closeModal = () => {
    modalOpen.value = false;
    editingId.value = null;
    galleryForm.image_file = null;
};

const submitGalleryModal = () => {
    if (editingId.value) {
        galleryForm
            .transform((data) => ({ ...data, _method: 'put' }))
            .post(`/admin/gallery/${editingId.value}`, {
                forceFormData: true,
                preserveScroll: true,
                onSuccess: () => closeModal(),
            });
    } else {
        galleryForm
            .transform((data) => data)
            .post('/admin/gallery', {
                forceFormData: true,
                preserveScroll: true,
                onSuccess: () => closeModal(),
            });
    }
};

const gallerySubmitLabel = computed(() => {
    if (galleryForm.processing) return 'Đang lưu...';
    return editingId.value ? 'Lưu thay đổi' : 'Thêm vào Gallery';
});

const deleteItem = async (id) => {
    const confirmed = await askConfirm('Xóa ảnh này khỏi Gallery? Ảnh lưu trong storage cũng sẽ bị xóa.');
    if (!confirmed) return;
    router.delete(`/admin/gallery/${id}`, { preserveScroll: true });
};

const onKeydown = (e) => {
    if (e.key === 'Escape' && modalOpen.value) {
        closeModal();
    }
};

onMounted(() => document.addEventListener('keydown', onKeydown));
onBeforeUnmount(() => document.removeEventListener('keydown', onKeydown));
</script>

<template>

    <Head title="Chỉnh sửa Trang Home" />

    <AdminLayout>
        <template #header>
            <h1 class="text-xl font-medium text-greige-800">Trang Home</h1>
        </template>

        <div class="space-y-8">
            <form @submit.prevent="savePage" class="space-y-6">
                <PageMetaBannerForm :form="pageForm" :show-banner="false" />

                <!-- Hero Section -->
                <div class="bg-white border border-greige-200 p-6 space-y-4">
                    <h2 class="text-lg font-medium text-greige-800 border-b border-greige-200 pb-3">
                        Hero Section
                    </h2>
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Hero
                                Location</label>
                            <input v-model="pageForm.sections.hero_location" type="text"
                                class="w-full px-3 py-2 text-sm border border-greige-300" />
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Hero
                                Tagline</label>
                            <input v-model="pageForm.sections.hero_tagline" type="text"
                                class="w-full px-3 py-2 text-sm border border-greige-300" />
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">H1 Ẩn
                                (SEO /
                                Accessibility)</label>
                            <input v-model="pageForm.sections.hero_sr_title" type="text"
                                class="w-full px-3 py-2 text-sm border border-greige-300" />
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Nút
                                CTA 1
                                (Label)</label>
                            <input v-model="pageForm.sections.hero_primary_cta_label" type="text"
                                class="w-full px-3 py-2 text-sm border border-greige-300" />
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Nút
                                CTA 1
                                (URL)</label>
                            <input v-model="pageForm.sections.hero_primary_cta_url" type="text"
                                class="w-full px-3 py-2 text-sm border border-greige-300" />
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Nút
                                CTA 2
                                (Label)</label>
                            <input v-model="pageForm.sections.hero_secondary_cta_label" type="text"
                                class="w-full px-3 py-2 text-sm border border-greige-300" />
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Nút
                                CTA 2
                                (URL)</label>
                            <input v-model="pageForm.sections.hero_secondary_cta_url" type="text"
                                class="w-full px-3 py-2 text-sm border border-greige-300" />
                        </div>
                        <div class="sm:col-span-2">
                            <ImageUploadField label="Ảnh nền Hero" v-model="pageForm.sections.hero_bg_image"
                                :preview-url="page.sections?.hero_bg_image_url" :file="pageForm.hero_bg_image_file"
                                @update:file="(f) => (pageForm.hero_bg_image_file = f)"
                                :error="pageForm.errors.hero_bg_image_file" />
                        </div>
                    </div>
                </div>

                <!-- Gallery Header & Visit Us Texts -->
                <div class="bg-white border border-greige-200 p-6 space-y-4">
                    <h2 class="text-lg font-medium text-greige-800 border-b border-greige-200 pb-3">
                        Tiêu đề Gallery & Visit Us
                    </h2>
                    <div class="grid sm:grid-cols-3 gap-4">
                        <div>
                            <label
                                class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Gallery
                                Eyebrow</label>
                            <input v-model="pageForm.sections.gallery_eyebrow" type="text"
                                class="w-full px-3 py-2 text-sm border border-greige-300" />
                        </div>
                        <div>
                            <label
                                class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Gallery
                                Heading</label>
                            <input v-model="pageForm.sections.gallery_heading" type="text"
                                class="w-full px-3 py-2 text-sm border border-greige-300" />
                        </div>
                        <div>
                            <label
                                class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Gallery
                                Note</label>
                            <input v-model="pageForm.sections.gallery_note" type="text"
                                class="w-full px-3 py-2 text-sm border border-greige-300" />
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Visit
                                Us
                                Eyebrow</label>
                            <input v-model="pageForm.sections.visit_eyebrow" type="text"
                                class="w-full px-3 py-2 text-sm border border-greige-300" />
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Visit
                                Us
                                Heading</label>
                            <input v-model="pageForm.sections.visit_heading" type="text"
                                class="w-full px-3 py-2 text-sm border border-greige-300" />
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Link
                                Google
                                Maps Label</label>
                            <input v-model="pageForm.sections.visit_map_link_label" type="text"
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

            <!-- Gallery Items Grid Management -->
            <div class="bg-white border border-greige-200 p-6 space-y-6">
                <div
                    class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-greige-200 pb-4">
                    <div>
                        <h2 class="text-lg font-medium text-greige-800">Ảnh Gallery</h2>
                    </div>
                    <button type="button" @click="openCreateModal"
                        class="inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-greige-600 hover:bg-greige-700 text-white text-xs font-medium uppercase tracking-wider rounded transition-colors shrink-0">
                        <span>+ Thêm ảnh mới</span>
                    </button>
                </div>

                <div v-if="galleryItems.length === 0"
                    class="py-12 text-center border border-dashed border-greige-300 bg-greige-50/50">
                    <p class="text-sm text-greige-500">Chưa có ảnh nào trong Gallery.</p>
                    <button type="button" @click="openCreateModal"
                        class="mt-3 px-4 py-2 bg-greige-600 text-white text-xs font-medium uppercase tracking-wider rounded">
                        + Thêm ảnh đầu tiên
                    </button>
                </div>

                <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    <div v-for="item in galleryItems" :key="item.id"
                        class="group border border-greige-200 bg-white rounded-md overflow-hidden flex flex-col hover:border-greige-400 transition-colors">
                        <div class="relative aspect-[4/3] bg-greige-100 overflow-hidden">
                            <img :src="item.image_url" :alt="item.alt_text || item.title"
                                class="w-full h-full object-cover" />
                            <div class="absolute top-2.5 left-2.5 flex items-center gap-1.5">
                                <span
                                    class="px-2 py-0.5 text-[11px] font-medium bg-white/95 text-greige-800 rounded shadow-sm">
                                    #{{ item.sort_order }} · {{ slotBadgeLabel(item.grid_slot) }}
                                </span>
                            </div>
                            <div class="absolute top-2.5 right-2.5">
                                <span :class="[
                                    'px-2.5 py-0.5 text-[10px] font-medium uppercase tracking-wider rounded shadow-sm backdrop-blur-sm',
                                    item.is_active
                                        ? 'bg-greige-600/95 text-greige-50'
                                        : 'bg-greige-200/95 text-greige-700 border border-greige-300',
                                ]">
                                    {{ item.is_active ? 'Hiển thị' : 'Đang ẩn' }}
                                </span>
                            </div>
                        </div>

                        <div class="p-4 flex-1 flex flex-col justify-between space-y-3">
                            <div>
                                <h3 class="font-medium text-sm text-greige-800 truncate">{{ item.title }}</h3>
                                <p v-if="item.lightbox_caption" class="text-xs text-greige-500 mt-0.5 truncate">
                                    Lightbox: {{ item.lightbox_caption }}
                                </p>
                                <p v-if="item.alt_text" class="text-[11px] text-greige-400 mt-1 line-clamp-1">
                                    {{ item.alt_text }}
                                </p>
                            </div>

                            <div class="flex items-center gap-2 pt-3 border-t border-greige-100">
                                <button type="button" @click="openEditModal(item)"
                                    class="flex-1 py-1.5 text-xs font-medium text-greige-700 border border-greige-300 rounded hover:bg-greige-50 transition-colors">
                                    Chỉnh sửa
                                </button>
                                <button type="button" @click="deleteItem(item.id)"
                                    class="px-3 py-1.5 text-xs font-medium text-red-700 border border-red-200 rounded hover:bg-red-50 transition-colors">
                                    Xóa
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Popup Modal: Add / Edit Gallery Image -->
        <div v-if="modalOpen"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-greige-900/50 backdrop-blur-sm"
            @click.self="closeModal">
            <div
                class="bg-white border border-greige-200 rounded-md shadow-xl w-full max-w-2xl max-h-[90vh] flex flex-col overflow-hidden">
                <div class="px-6 py-4 border-b border-greige-200 flex items-center justify-between shrink-0">
                    <h3 class="text-lg font-medium text-greige-800">
                        {{ editingId ? 'Chỉnh sửa ảnh Gallery' : 'Thêm ảnh Gallery mới' }}
                    </h3>
                    <button type="button" @click="closeModal"
                        class="text-greige-400 hover:text-greige-800 text-2xl leading-none" aria-label="Đóng">
                        &times;
                    </button>
                </div>

                <form @submit.prevent="submitGalleryModal" class="p-6 overflow-y-auto space-y-4">
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                                Caption ngắn trên thẻ ảnh *
                            </label>
                            <input v-model="galleryForm.title" type="text" required placeholder="VD: Refined Manicure"
                                class="w-full px-3 py-2 text-sm border border-greige-300 rounded focus:outline-none focus:border-greige-600" />
                            <p v-if="galleryForm.errors.title" class="text-xs text-red-600 mt-1">{{
                                galleryForm.errors.title }}
                            </p>
                        </div>

                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                                Caption khi phóng to (Lightbox)
                            </label>
                            <input v-model="galleryForm.lightbox_caption" type="text"
                                placeholder="VD: Refined Natural Manicure"
                                class="w-full px-3 py-2 text-sm border border-greige-300 rounded focus:outline-none focus:border-greige-600" />
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                                Alt text (Mô tả ảnh cho SEO)
                            </label>
                            <input v-model="galleryForm.alt_text" type="text" placeholder="Mô tả nội dung bức ảnh..."
                                class="w-full px-3 py-2 text-sm border border-greige-300 rounded focus:outline-none focus:border-greige-600" />
                        </div>

                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                                Kiểu khung hiển thị (Grid Slot)
                            </label>
                            <select v-model.number="galleryForm.grid_slot"
                                class="w-full px-3 py-2 text-sm border border-greige-300 rounded bg-white focus:outline-none focus:border-greige-600">
                                <option v-for="opt in gridSlotOptions" :key="opt.value" :value="opt.value">
                                    {{ opt.label }}
                                </option>
                            </select>
                        </div>

                        <div class="grid grid-cols-2 gap-3 items-end">
                            <div>
                                <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                                    Thứ tự
                                </label>
                                <input v-model.number="galleryForm.sort_order" type="number" min="0"
                                    class="w-full px-3 py-2 text-sm border border-greige-300 rounded focus:outline-none focus:border-greige-600" />
                            </div>

                            <label
                                class="flex items-center gap-2 text-xs font-medium text-greige-700 pb-2.5 cursor-pointer">
                                <input v-model="galleryForm.is_active" type="checkbox"
                                    class="rounded border-greige-300 text-greige-600" />
                                Hiển thị trên web
                            </label>
                        </div>
                    </div>

                    <ImageUploadField label="Ảnh Gallery" v-model="galleryForm.image_path" :preview-url="modalPreviewUrl" :file="galleryForm.image_file"
                        @update:file="(f) => (galleryForm.image_file = f)"
                        :error="galleryForm.errors.image_file || galleryForm.errors.image_path" />

                    <div class="pt-4 border-t border-greige-200 flex items-center justify-end gap-2">
                        <button type="button" @click="closeModal"
                            class="px-4 py-2 text-xs font-medium border border-greige-300 rounded text-greige-700 hover:bg-greige-50">
                            Hủy
                        </button>
                        <button type="submit" :disabled="galleryForm.processing"
                            class="px-5 py-2 bg-greige-600 hover:bg-greige-700 text-white text-xs font-medium uppercase tracking-wider rounded disabled:opacity-50">
                            {{ gallerySubmitLabel }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>
