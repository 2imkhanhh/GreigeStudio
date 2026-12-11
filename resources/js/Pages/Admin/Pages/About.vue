<script setup>
import { ref } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import PageMetaBannerForm from '@/Components/Admin/PageMetaBannerForm.vue';
import ImageUploadField from '@/Components/Admin/ImageUploadField.vue';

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

// Spreads CRUD
const editingSpreadId = ref(null);
const editSpreadPreview = ref('');
const editSpreadForm = useForm({
    alt_text: '',
    image_position: 'left',
    paragraphs_text: '',
    image_path: '',
    image_file: null,
    sort_order: 1,
    is_active: true,
});

const startEditSpread = (s) => {
    editingSpreadId.value = s.id;
    editSpreadForm.alt_text = s.alt_text || '';
    editSpreadForm.image_position = s.image_position || 'left';
    editSpreadForm.paragraphs_text = (s.paragraphs || []).join('\n\n');
    editSpreadForm.image_path = s.image_path || '';
    editSpreadForm.image_file = null;
    editSpreadForm.sort_order = s.sort_order;
    editSpreadForm.is_active = s.is_active;
    editSpreadPreview.value = s.image_url || '';
};

const saveSpread = (id) => {
    editSpreadForm
        .transform((data) => ({ ...data, _method: 'put' }))
        .post(`/admin/about/spreads/${id}`, {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => {
                editingSpreadId.value = null;
                editSpreadForm.image_file = null;
            },
        });
};

const newSpreadForm = useForm({
    alt_text: '',
    image_position: 'left',
    paragraphs_text: '',
    image_path: '',
    image_file: null,
    sort_order: (props.spreads?.length || 0) + 1,
    is_active: true,
});

const addSpread = () => {
    newSpreadForm.post('/admin/about/spreads', {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => newSpreadForm.reset('alt_text', 'paragraphs_text', 'image_path', 'image_file'),
    });
};

const deleteSpread = (id) => {
    if (!confirm('Xóa khối câu chuyện này?')) return;
    router.delete(`/admin/about/spreads/${id}`, { preserveScroll: true });
};

// Pillars CRUD
const editingPillarId = ref(null);
const editPillarForm = useForm({ number_label: '', title: '', description: '', sort_order: 1, is_active: true });
const newPillarForm = useForm({
    number_label: '04',
    title: '',
    description: '',
    sort_order: (props.pillars?.length || 0) + 1,
    is_active: true,
});

const startEditPillar = (p) => {
    editingPillarId.value = p.id;
    editPillarForm.number_label = p.number_label;
    editPillarForm.title = p.title;
    editPillarForm.description = p.description;
    editPillarForm.sort_order = p.sort_order;
    editPillarForm.is_active = p.is_active;
};

const savePillar = (id) => {
    editPillarForm.put(`/admin/about/pillars/${id}`, {
        preserveScroll: true,
        onSuccess: () => (editingPillarId.value = null),
    });
};

const addPillar = () => {
    newPillarForm.post('/admin/about/pillars', {
        preserveScroll: true,
        onSuccess: () => newPillarForm.reset('title', 'description'),
    });
};

const deletePillar = (id) => {
    if (!confirm('Xóa Pillar này?')) return;
    router.delete(`/admin/about/pillars/${id}`, { preserveScroll: true });
};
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
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Welcome Statement</label>
                            <input v-model="pageForm.sections.welcome_statement" type="text" class="w-full px-3 py-2 text-sm border border-greige-300" />
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Pillars Eyebrow</label>
                            <input v-model="pageForm.sections.pillars_eyebrow" type="text" class="w-full px-3 py-2 text-sm border border-greige-300" />
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Pillars Heading</label>
                            <input v-model="pageForm.sections.pillars_heading" type="text" class="w-full px-3 py-2 text-sm border border-greige-300" />
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Signature Tagline</label>
                            <input v-model="pageForm.sections.signature_tagline" type="text" class="w-full px-3 py-2 text-sm border border-greige-300" />
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Signature Brand</label>
                            <input v-model="pageForm.sections.signature_brand" type="text" class="w-full px-3 py-2 text-sm border border-greige-300" />
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Nút 1 (Label)</label>
                            <input v-model="pageForm.sections.signature_primary_label" type="text" class="w-full px-3 py-2 text-sm border border-greige-300" />
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Nút 1 (URL)</label>
                            <input v-model="pageForm.sections.signature_primary_url" type="text" class="w-full px-3 py-2 text-sm border border-greige-300" />
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Nút 2 (Label)</label>
                            <input v-model="pageForm.sections.signature_secondary_label" type="text" class="w-full px-3 py-2 text-sm border border-greige-300" />
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Nút 2 (URL)</label>
                            <input v-model="pageForm.sections.signature_secondary_url" type="text" class="w-full px-3 py-2 text-sm border border-greige-300" />
                        </div>
                    </div>

                    <div class="pt-4 border-t border-greige-200 flex justify-end">
                        <button type="submit" :disabled="pageForm.processing" class="px-6 py-2.5 bg-greige-600 hover:bg-greige-700 text-white text-xs font-medium uppercase tracking-wider">
                            Lưu thông tin Trang About Us
                        </button>
                    </div>
                </div>
            </form>

            <!-- Editorial Spreads CRUD -->
            <div class="bg-white border border-greige-200 p-6 space-y-5">
                <h2 class="text-lg font-medium text-greige-800 border-b border-greige-200 pb-3">
                    Các khối câu chuyện (Editorial Spreads)
                </h2>

                <div v-for="s in spreads" :key="s.id" class="border border-greige-200 p-4 bg-greige-50/40">
                    <div v-if="editingSpreadId === s.id" class="space-y-4">
                        <div class="grid sm:grid-cols-3 gap-3">
                            <div>
                                <label class="block text-xs font-medium mb-1">Vị trí ảnh</label>
                                <select v-model="editSpreadForm.image_position" class="w-full px-3 py-2 text-sm border border-greige-300 bg-white">
                                    <option value="left">Ảnh bên trái</option>
                                    <option value="right">Ảnh bên phải</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium mb-1">Thứ tự</label>
                                <input v-model.number="editSpreadForm.sort_order" type="number" class="w-full px-3 py-2 text-sm border border-greige-300 bg-white" />
                            </div>
                            <label class="flex items-center gap-2 text-xs pt-6"><input v-model="editSpreadForm.is_active" type="checkbox" /> Hiển thị</label>
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1">Các đoạn văn (mỗi đoạn 1 dòng)</label>
                            <textarea v-model="editSpreadForm.paragraphs_text" rows="4" class="w-full px-3 py-2 text-sm border border-greige-300 bg-white" />
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1">Alt Text</label>
                            <input v-model="editSpreadForm.alt_text" type="text" class="w-full px-3 py-2 text-sm border border-greige-300 bg-white" />
                        </div>
                        <ImageUploadField
                            label="Ảnh Spread"
                            v-model="editSpreadForm.image_path"
                            :preview-url="editSpreadPreview"
                            :file="editSpreadForm.image_file"
                            @update:file="(f) => (editSpreadForm.image_file = f)"
                        />
                        <div class="flex gap-2 justify-end">
                            <button type="button" @click="saveSpread(s.id)" class="px-4 py-1.5 bg-greige-600 text-white text-xs rounded">Lưu</button>
                            <button type="button" @click="editingSpreadId = null" class="px-4 py-1.5 border border-greige-300 text-xs rounded bg-white">Hủy</button>
                        </div>
                    </div>

                    <div v-else class="flex flex-col sm:flex-row justify-between gap-4">
                        <div class="flex gap-4">
                            <img :src="s.image_url" :alt="s.alt_text" class="w-24 h-20 object-cover border border-greige-200 bg-white shrink-0" />
                            <div class="space-y-1">
                                <span class="text-[11px] uppercase tracking-wider px-2 py-0.5 bg-greige-100 rounded">
                                    Ảnh bên {{ s.image_position === 'right' ? 'phải' : 'trái' }} · #{{ s.sort_order }}
                                </span>
                                <p v-for="(p, i) in s.paragraphs" :key="i" class="text-xs text-greige-700 line-clamp-2">{{ p }}</p>
                            </div>
                        </div>
                        <div class="flex gap-2 shrink-0 items-start">
                            <button type="button" @click="startEditSpread(s)" class="px-3 py-1 text-xs border border-greige-300 bg-white">Sửa</button>
                            <button type="button" @click="deleteSpread(s.id)" class="px-3 py-1 text-xs border border-red-200 text-red-700 bg-white">Xóa</button>
                        </div>
                    </div>
                </div>

                <form @submit.prevent="addSpread" class="border-t border-greige-200 pt-5 space-y-4">
                    <h3 class="text-base font-medium text-greige-800">Thêm khối câu chuyện mới</h3>
                    <div class="grid sm:grid-cols-2 gap-3">
                        <select v-model="newSpreadForm.image_position" class="px-3 py-2 text-sm border border-greige-300">
                            <option value="left">Ảnh bên trái</option>
                            <option value="right">Ảnh bên phải</option>
                        </select>
                        <input v-model="newSpreadForm.alt_text" type="text" placeholder="Alt text mô tả ảnh" class="px-3 py-2 text-sm border border-greige-300" />
                    </div>
                    <textarea v-model="newSpreadForm.paragraphs_text" rows="3" required placeholder="Nhập nội dung đoạn văn (xuống dòng để tách đoạn)..." class="w-full px-3 py-2 text-sm border border-greige-300" />
                    <ImageUploadField label="Ảnh Spread" v-model="newSpreadForm.image_path" :file="newSpreadForm.image_file" @update:file="(f) => (newSpreadForm.image_file = f)" />
                    <button type="submit" class="px-5 py-2 bg-greige-600 text-white text-xs font-medium uppercase tracking-wider">Thêm khối</button>
                </form>
            </div>

            <!-- Pillars CRUD -->
            <div class="bg-white border border-greige-200 p-6 space-y-5">
                <h2 class="text-lg font-medium text-greige-800 border-b border-greige-200 pb-3">
                    Giá trị cốt lõi (Pillars)
                </h2>

                <div class="divide-y divide-greige-200">
                    <div v-for="p in pillars" :key="p.id" class="py-3">
                        <div v-if="editingPillarId === p.id" class="grid sm:grid-cols-6 gap-2 items-center">
                            <input v-model="editPillarForm.number_label" type="text" class="px-2 py-1.5 text-sm border border-greige-300" />
                            <input v-model="editPillarForm.title" type="text" class="px-2 py-1.5 text-sm border border-greige-300" />
                            <input v-model="editPillarForm.description" type="text" class="sm:col-span-2 px-2 py-1.5 text-sm border border-greige-300" />
                            <label class="flex items-center gap-1 text-xs"><input v-model="editPillarForm.is_active" type="checkbox" /> Bật</label>
                            <div class="flex gap-2 justify-end">
                                <button type="button" @click="savePillar(p.id)" class="px-3 py-1 bg-greige-600 text-white text-xs rounded">Lưu</button>
                                <button type="button" @click="editingPillarId = null" class="px-3 py-1 border text-xs rounded">Hủy</button>
                            </div>
                        </div>
                        <div v-else class="flex items-center justify-between gap-4">
                            <div>
                                <span class="text-base font-medium text-greige-600 mr-2">{{ p.number_label }}</span>
                                <span class="font-medium text-sm">{{ p.title }}</span>
                                <p class="text-xs text-greige-500 mt-0.5">{{ p.description }}</p>
                            </div>
                            <div class="flex gap-2">
                                <button type="button" @click="startEditPillar(p)" class="px-3 py-1 text-xs border border-greige-300">Sửa</button>
                                <button type="button" @click="deletePillar(p.id)" class="px-3 py-1 text-xs border border-red-200 text-red-700">Xóa</button>
                            </div>
                        </div>
                    </div>
                </div>

                <form @submit.prevent="addPillar" class="border-t border-greige-200 pt-4 grid sm:grid-cols-5 gap-3">
                    <input v-model="newPillarForm.number_label" type="text" required placeholder="04" class="px-3 py-2 text-sm border border-greige-300" />
                    <input v-model="newPillarForm.title" type="text" required placeholder="Tiêu đề" class="px-3 py-2 text-sm border border-greige-300" />
                    <input v-model="newPillarForm.description" type="text" required placeholder="Mô tả ngắn" class="sm:col-span-2 px-3 py-2 text-sm border border-greige-300" />
                    <button type="submit" class="px-4 py-2 bg-greige-600 text-white text-xs font-medium uppercase">Thêm Pillar</button>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>

