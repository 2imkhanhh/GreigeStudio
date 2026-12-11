<script setup>
import { ref } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import PageMetaBannerForm from '@/Components/Admin/PageMetaBannerForm.vue';
import ImageUploadField from '@/Components/Admin/ImageUploadField.vue';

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

// Gallery CRUD
const newGalleryForm = useForm({
    title: '',
    lightbox_caption: '',
    alt_text: '',
    image_path: '',
    image_file: null,
    grid_slot: 3,
    sort_order: (props.galleryItems?.length || 0) + 1,
    is_active: true,
});

const addGalleryItem = () => {
    newGalleryForm.post('/admin/gallery', {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => newGalleryForm.reset('title', 'lightbox_caption', 'alt_text', 'image_path', 'image_file'),
    });
};

const editingId = ref(null);
const editGalleryForm = useForm({
    title: '',
    lightbox_caption: '',
    alt_text: '',
    image_path: '',
    image_file: null,
    grid_slot: 3,
    sort_order: 1,
    is_active: true,
});
const editPreviewUrl = ref('');

const startEdit = (item) => {
    editingId.value = item.id;
    editGalleryForm.title = item.title;
    editGalleryForm.lightbox_caption = item.lightbox_caption || '';
    editGalleryForm.alt_text = item.alt_text || '';
    editGalleryForm.image_path = item.image_path || '';
    editGalleryForm.image_file = null;
    editGalleryForm.grid_slot = item.grid_slot || 3;
    editGalleryForm.sort_order = item.sort_order;
    editGalleryForm.is_active = item.is_active;
    editPreviewUrl.value = item.image_url || '';
};

const saveEdit = (id) => {
    editGalleryForm
        .transform((data) => ({ ...data, _method: 'put' }))
        .post(`/admin/gallery/${id}`, {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => {
                editingId.value = null;
                editGalleryForm.image_file = null;
            },
        });
};

const deleteItem = (id) => {
    if (!confirm('Xóa ảnh này khỏi Gallery? Ảnh lưu trong storage cũng sẽ bị xóa.')) return;
    router.delete(`/admin/gallery/${id}`, { preserveScroll: true });
};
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
                            {{ pageForm.processing ? 'Đang lưu...' : 'Lưu thông tin Trang Home' }}
                        </button>
                    </div>
                </div>
            </form>

            <!-- Gallery Items CRUD -->
            <div class="bg-white border border-greige-200 p-6 space-y-6">
                <h2 class="text-lg font-medium text-greige-800 border-b border-greige-200 pb-3">
                    Quản lý ảnh Gallery
                </h2>

                <div class="space-y-4">
                    <div v-for="item in galleryItems" :key="item.id"
                        class="border border-greige-200 p-4 bg-greige-50/40">
                        <div v-if="editingId === item.id" class="space-y-4">
                            <div class="grid sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-medium text-greige-700 mb-1">Caption thẻ
                                        ảnh</label>
                                    <input v-model="editGalleryForm.title" type="text"
                                        class="w-full px-3 py-1.5 text-sm border border-greige-300 bg-white" />
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-greige-700 mb-1">Caption
                                        Lightbox</label>
                                    <input v-model="editGalleryForm.lightbox_caption" type="text"
                                        class="w-full px-3 py-1.5 text-sm border border-greige-300 bg-white" />
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-greige-700 mb-1">Alt Text</label>
                                    <input v-model="editGalleryForm.alt_text" type="text"
                                        class="w-full px-3 py-1.5 text-sm border border-greige-300 bg-white" />
                                </div>
                                <div class="grid grid-cols-3 gap-2">
                                    <div>
                                        <label class="block text-xs font-medium text-greige-700 mb-1">Kiểu ô
                                            (1-6)</label>
                                        <input v-model.number="editGalleryForm.grid_slot" type="number" min="1" max="6"
                                            class="w-full px-2 py-1.5 text-sm border border-greige-300 bg-white" />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-greige-700 mb-1">Thứ tự</label>
                                        <input v-model.number="editGalleryForm.sort_order" type="number" min="0"
                                            class="w-full px-2 py-1.5 text-sm border border-greige-300 bg-white" />
                                    </div>
                                    <label class="flex items-center gap-1.5 text-xs pt-5">
                                        <input v-model="editGalleryForm.is_active" type="checkbox" /> Hiển thị
                                    </label>
                                </div>
                            </div>

                            <ImageUploadField label="Thay ảnh mới" v-model="editGalleryForm.image_path"
                                :preview-url="editPreviewUrl" :file="editGalleryForm.image_file"
                                @update:file="(f) => (editGalleryForm.image_file = f)"
                                :error="editGalleryForm.errors.image_file" />

                            <div class="flex gap-2 justify-end">
                                <button type="button" @click="saveEdit(item.id)" :disabled="editGalleryForm.processing"
                                    class="px-4 py-1.5 bg-greige-600 text-white text-xs font-medium rounded">
                                    Lưu thay đổi
                                </button>
                                <button type="button" @click="editingId = null"
                                    class="px-4 py-1.5 border border-greige-300 text-xs rounded bg-white">
                                    Hủy
                                </button>
                            </div>
                        </div>

                        <div v-else class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                            <div class="flex items-center gap-4">
                                <img :src="item.image_url" :alt="item.alt_text"
                                    class="w-20 h-16 object-cover border border-greige-200 bg-white" />
                                <div>
                                    <h3 class="font-medium text-sm text-greige-800">
                                        {{ item.title }}
                                        <span v-if="!item.is_active"
                                            class="ml-2 text-[10px] px-2 py-0.5 bg-red-50 text-red-700 rounded">Đang
                                            ẩn</span>
                                    </h3>
                                    <p class="text-xs text-greige-500">Lightbox: {{ item.lightbox_caption }}</p>
                                    <p class="text-[11px] text-greige-400">Slot #{{ item.grid_slot }} · Thứ tự {{
                                        item.sort_order }}</p>
                                </div>
                            </div>
                            <div class="flex gap-2">
                                <button type="button" @click="startEdit(item)"
                                    class="px-3 py-1.5 text-xs border border-greige-300 bg-white hover:bg-greige-100">Sửa</button>
                                <button type="button" @click="deleteItem(item.id)"
                                    class="px-3 py-1.5 text-xs border border-red-200 text-red-700 bg-white hover:bg-red-50">Xóa</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Add New Gallery Item -->
                <form @submit.prevent="addGalleryItem" class="border-t border-greige-200 pt-6 space-y-4">
                    <h3 class="text-base font-medium text-greige-800">Thêm ảnh Gallery mới</h3>
                    <div class="grid sm:grid-cols-2 gap-3">
                        <input v-model="newGalleryForm.title" type="text" required
                            placeholder="Caption ngắn (VD: Soft Gel Finish)"
                            class="px-3 py-2 text-sm border border-greige-300" />
                        <input v-model="newGalleryForm.lightbox_caption" type="text"
                            placeholder="Caption trong Lightbox" class="px-3 py-2 text-sm border border-greige-300" />
                        <input v-model="newGalleryForm.alt_text" type="text" placeholder="Alt text mô tả ảnh"
                            class="px-3 py-2 text-sm border border-greige-300" />
                        <div class="grid grid-cols-2 gap-2">
                            <input v-model.number="newGalleryForm.grid_slot" type="number" min="1" max="6"
                                placeholder="Kiểu ô (1-6)" class="px-3 py-2 text-sm border border-greige-300" />
                            <input v-model.number="newGalleryForm.sort_order" type="number" min="0" placeholder="Thứ tự"
                                class="px-3 py-2 text-sm border border-greige-300" />
                        </div>
                    </div>
                    <ImageUploadField label="Chọn ảnh tải lên Storage" v-model="newGalleryForm.image_path"
                        :file="newGalleryForm.image_file" @update:file="(f) => (newGalleryForm.image_file = f)"
                        :error="newGalleryForm.errors.image_file" />
                    <button type="submit" :disabled="newGalleryForm.processing"
                        class="px-5 py-2 bg-greige-600 hover:bg-greige-700 text-white text-xs font-medium uppercase tracking-wider">
                        {{ newGalleryForm.processing ? 'Đang tải lên...' : 'Thêm vào Gallery' }}
                    </button>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>
