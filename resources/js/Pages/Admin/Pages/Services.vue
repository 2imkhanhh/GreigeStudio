<script setup>
import { ref } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import PageMetaBannerForm from '@/Components/Admin/PageMetaBannerForm.vue';
import ImageUploadField from '@/Components/Admin/ImageUploadField.vue';

const props = defineProps({
    page: Object,
    menuImages: Array,
    categories: Array,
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
        display_mode: sec.display_mode || 'image',
        all_filter_label: sec.all_filter_label || 'All Treatments',
        closing_text: sec.closing_text || '',
        closing_sub: sec.closing_sub || '',
        closing_cta_label: sec.closing_cta_label || '',
        closing_cta_url: sec.closing_cta_url || '',
    },
});

const savePage = () => {
    pageForm
        .transform((data) => ({ ...data, _method: 'put' }))
        .post('/admin/pages/services', {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => (pageForm.banner_image_file = null),
        });
};

// Menu Images CRUD
const newImageForm = useForm({
    title: '',
    alt_text: '',
    image_path: '',
    image_file: null,
    sort_order: (props.menuImages?.length || 0) + 1,
    is_active: true,
});

const addMenuImage = () => {
    newImageForm.post('/admin/services/menu-images', {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => newImageForm.reset('title', 'alt_text', 'image_path', 'image_file'),
    });
};

const editingImgId = ref(null);
const editImgPreview = ref('');
const editImgForm = useForm({
    title: '',
    alt_text: '',
    image_path: '',
    image_file: null,
    sort_order: 1,
    is_active: true,
});

const startEditImg = (img) => {
    editingImgId.value = img.id;
    editImgForm.title = img.title || '';
    editImgForm.alt_text = img.alt_text || '';
    editImgForm.image_path = img.image_path || '';
    editImgForm.image_file = null;
    editImgForm.sort_order = img.sort_order;
    editImgForm.is_active = img.is_active;
    editImgPreview.value = img.image_url || '';
};

const saveEditImg = (id) => {
    editImgForm
        .transform((data) => ({ ...data, _method: 'put' }))
        .post(`/admin/services/menu-images/${id}`, {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => {
                editingImgId.value = null;
                editImgForm.image_file = null;
            },
        });
};

const deleteMenuImage = (id) => {
    if (!confirm('Xóa ảnh menu này?')) return;
    router.delete(`/admin/services/menu-images/${id}`, { preserveScroll: true });
};

// Categories CRUD
const newCatForm = useForm({
    name: '',
    description: '',
    sort_order: (props.categories?.length || 0) + 1,
    is_active: true,
});
const addCategory = () => {
    newCatForm.post('/admin/services/categories', {
        preserveScroll: true,
        onSuccess: () => newCatForm.reset('name', 'description'),
    });
};
const deleteCategory = (id) => {
    if (!confirm('Xóa danh mục này và toàn bộ dịch vụ bên trong?')) return;
    router.delete(`/admin/services/categories/${id}`, { preserveScroll: true });
};

// Services CRUD
const newServiceForm = useForm({
    service_category_id: props.categories?.[0]?.id || '',
    name: '',
    description: '',
    price_display: '',
    duration_display: '',
    is_featured: false,
    sort_order: 1,
    is_active: true,
});

const addService = () => {
    newServiceForm.post('/admin/services/items', {
        preserveScroll: true,
        onSuccess: () => newServiceForm.reset('name', 'description', 'price_display', 'duration_display', 'is_featured'),
    });
};

const editingServiceId = ref(null);
const editServiceForm = useForm({
    service_category_id: '',
    name: '',
    description: '',
    price_display: '',
    duration_display: '',
    is_featured: false,
    sort_order: 1,
    is_active: true,
});

const startEditService = (srv) => {
    editingServiceId.value = srv.id;
    editServiceForm.service_category_id = srv.service_category_id;
    editServiceForm.name = srv.name;
    editServiceForm.description = srv.description || '';
    editServiceForm.price_display = srv.price_display || '';
    editServiceForm.duration_display = srv.duration_display || '';
    editServiceForm.is_featured = srv.is_featured;
    editServiceForm.sort_order = srv.sort_order;
    editServiceForm.is_active = srv.is_active;
};

const saveService = (id) => {
    editServiceForm.put(`/admin/services/items/${id}`, {
        preserveScroll: true,
        onSuccess: () => (editingServiceId.value = null),
    });
};

const deleteService = (id) => {
    if (!confirm('Xóa dịch vụ này?')) return;
    router.delete(`/admin/services/items/${id}`, { preserveScroll: true });
};
</script>

<template>
    <Head title="Chỉnh sửa Trang Services" />

    <AdminLayout>
        <template #header>
            <h1 class="text-xl font-medium text-greige-800">Trang Services & Menu</h1>
        </template>

        <div class="space-y-8">
            <form @submit.prevent="savePage" class="space-y-6">
                <PageMetaBannerForm :form="pageForm" :banner-preview-url="page.banner_image_url" />

                <!-- Display Mode & Closing CTA -->
                <div class="bg-white border border-greige-200 p-6 space-y-5">
                    <h2 class="text-lg font-medium text-greige-800 border-b border-greige-200 pb-3">
                        Chế độ hiển thị Menu & Closing CTA
                    </h2>

                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-2">
                            Chế độ hiển thị trên trang Services
                        </label>
                        <div class="grid sm:grid-cols-3 gap-3">
                            <label class="flex items-start gap-2.5 p-3 border cursor-pointer" :class="pageForm.sections.display_mode === 'image' ? 'border-greige-600 bg-greige-50' : 'border-greige-200'">
                                <input v-model="pageForm.sections.display_mode" type="radio" value="image" class="mt-0.5" />
                                <div>
                                    <span class="block text-sm font-medium">Chỉ Ảnh Menu</span>
                                    <span class="block text-xs text-greige-500">Hiển thị ảnh menu.jpg gốc</span>
                                </div>
                            </label>
                            <label class="flex items-start gap-2.5 p-3 border cursor-pointer" :class="pageForm.sections.display_mode === 'list' ? 'border-greige-600 bg-greige-50' : 'border-greige-200'">
                                <input v-model="pageForm.sections.display_mode" type="radio" value="list" class="mt-0.5" />
                                <div>
                                    <span class="block text-sm font-medium">Bảng dịch vụ chi tiết</span>
                                    <span class="block text-xs text-greige-500">Có bộ lọc danh mục & giá</span>
                                </div>
                            </label>
                            <label class="flex items-start gap-2.5 p-3 border cursor-pointer" :class="pageForm.sections.display_mode === 'both' ? 'border-greige-600 bg-greige-50' : 'border-greige-200'">
                                <input v-model="pageForm.sections.display_mode" type="radio" value="both" class="mt-0.5" />
                                <div>
                                    <span class="block text-sm font-medium">Cả hai chế độ</span>
                                    <span class="block text-xs text-greige-500">Ảnh menu + Bảng dịch vụ</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Nhãn nút "Tất cả" bộ lọc</label>
                            <input v-model="pageForm.sections.all_filter_label" type="text" class="w-full px-3 py-2 text-sm border border-greige-300" />
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Closing Heading</label>
                            <input v-model="pageForm.sections.closing_text" type="text" class="w-full px-3 py-2 text-sm border border-greige-300" />
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Closing Subtext</label>
                            <input v-model="pageForm.sections.closing_sub" type="text" class="w-full px-3 py-2 text-sm border border-greige-300" />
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
                        <button type="submit" :disabled="pageForm.processing" class="px-6 py-2.5 bg-greige-600 hover:bg-greige-700 text-white text-xs font-medium uppercase tracking-wider">
                            Lưu cấu hình Services
                        </button>
                    </div>
                </div>
            </form>

            <!-- Mode 1: Menu Images -->
            <div class="bg-white border border-greige-200 p-6 space-y-5">
                <h2 class="text-lg font-medium text-greige-800 border-b border-greige-200 pb-3">
                    Chế độ 1: Ảnh Menu (Lưu vào Storage)
                </h2>

                <div v-for="img in menuImages" :key="img.id" class="border border-greige-200 p-4 bg-greige-50/40">
                    <div v-if="editingImgId === img.id" class="space-y-4">
                        <div class="grid sm:grid-cols-3 gap-3">
                            <input v-model="editImgForm.title" type="text" placeholder="Tiêu đề" class="px-3 py-1.5 text-sm border border-greige-300 bg-white" />
                            <input v-model="editImgForm.alt_text" type="text" placeholder="Alt text" class="px-3 py-1.5 text-sm border border-greige-300 bg-white" />
                            <label class="flex items-center gap-2 text-xs"><input v-model="editImgForm.is_active" type="checkbox" /> Hiển thị</label>
                        </div>
                        <ImageUploadField label="Ảnh Menu" v-model="editImgForm.image_path" :preview-url="editImgPreview" :file="editImgForm.image_file" @update:file="(f) => (editImgForm.image_file = f)" />
                        <div class="flex gap-2 justify-end">
                            <button type="button" @click="saveEditImg(img.id)" class="px-4 py-1.5 bg-greige-600 text-white text-xs rounded">Lưu</button>
                            <button type="button" @click="editingImgId = null" class="px-4 py-1.5 border text-xs rounded bg-white">Hủy</button>
                        </div>
                    </div>
                    <div v-else class="flex items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <img :src="img.image_url" :alt="img.alt_text" class="w-20 h-24 object-cover border border-greige-200 bg-white" />
                            <div>
                                <p class="font-medium text-sm">{{ img.title }}</p>
                                <p class="text-xs text-greige-500">{{ img.image_path }}</p>
                            </div>
                        </div>
                        <div class="flex gap-2">
                            <button type="button" @click="startEditImg(img)" class="px-3 py-1 text-xs border border-greige-300 bg-white">Sửa / Thay ảnh</button>
                            <button type="button" @click="deleteMenuImage(img.id)" class="px-3 py-1 text-xs border border-red-200 text-red-700 bg-white">Xóa</button>
                        </div>
                    </div>
                </div>

                <form @submit.prevent="addMenuImage" class="border-t border-greige-200 pt-4 space-y-3">
                    <h3 class="text-base font-medium">Thêm ảnh Menu mới</h3>
                    <div class="grid sm:grid-cols-2 gap-3">
                        <input v-model="newImageForm.title" type="text" placeholder="Tiêu đề (VD: Pedicure Menu)" class="px-3 py-2 text-sm border border-greige-300" />
                        <input v-model="newImageForm.alt_text" type="text" placeholder="Alt text" class="px-3 py-2 text-sm border border-greige-300" />
                    </div>
                    <ImageUploadField label="File ảnh Menu" v-model="newImageForm.image_path" :file="newImageForm.image_file" @update:file="(f) => (newImageForm.image_file = f)" />
                    <button type="submit" class="px-5 py-2 bg-greige-600 text-white text-xs font-medium uppercase">Thêm ảnh Menu</button>
                </form>
            </div>

            <!-- Mode 2: Categories & Service Items -->
            <div class="bg-white border border-greige-200 p-6 space-y-6">
                <h2 class="text-lg font-medium text-greige-800 border-b border-greige-200 pb-3">
                    Chế độ 2: Danh mục & Bảng dịch vụ chi tiết
                </h2>

                <!-- Add Category -->
                <form @submit.prevent="addCategory" class="grid sm:grid-cols-4 gap-3 bg-greige-50 p-4 border border-greige-200">
                    <input v-model="newCatForm.name" type="text" required placeholder="Tên danh mục (VD: Nail Art)" class="px-3 py-2 text-sm border border-greige-300 bg-white" />
                    <input v-model="newCatForm.description" type="text" placeholder="Mô tả danh mục" class="sm:col-span-2 px-3 py-2 text-sm border border-greige-300 bg-white" />
                    <button type="submit" class="px-4 py-2 bg-greige-600 text-white text-xs font-medium uppercase">Thêm Danh mục</button>
                </form>

                <!-- List Categories + Items -->
                <div v-for="cat in categories" :key="cat.id" class="border border-greige-200 p-4 space-y-3">
                    <div class="flex items-center justify-between border-b border-greige-200 pb-2">
                        <div>
                            <h3 class="text-base font-medium text-greige-800">{{ cat.name }}</h3>
                            <p v-if="cat.description" class="text-xs text-greige-500">{{ cat.description }}</p>
                        </div>
                        <button type="button" @click="deleteCategory(cat.id)" class="text-xs text-red-700 hover:underline">Xóa danh mục</button>
                    </div>

                    <div class="divide-y divide-greige-100">
                        <div v-for="srv in cat.services" :key="srv.id" class="py-2.5">
                            <div v-if="editingServiceId === srv.id" class="grid sm:grid-cols-6 gap-2 items-center">
                                <input v-model="editServiceForm.name" type="text" class="sm:col-span-2 px-2 py-1.5 text-sm border border-greige-300" />
                                <input v-model="editServiceForm.price_display" type="text" placeholder="Giá" class="px-2 py-1.5 text-sm border border-greige-300" />
                                <input v-model="editServiceForm.duration_display" type="text" placeholder="Thời gian" class="px-2 py-1.5 text-sm border border-greige-300" />
                                <label class="flex items-center gap-1 text-xs"><input v-model="editServiceForm.is_featured" type="checkbox" /> Signature</label>
                                <div class="flex gap-1 justify-end">
                                    <button type="button" @click="saveService(srv.id)" class="px-2.5 py-1 bg-greige-600 text-white text-xs rounded">Lưu</button>
                                    <button type="button" @click="editingServiceId = null" class="px-2.5 py-1 border text-xs rounded">Hủy</button>
                                </div>
                                <input v-model="editServiceForm.description" type="text" placeholder="Mô tả" class="sm:col-span-6 px-2 py-1.5 text-xs border border-greige-300" />
                            </div>
                            <div v-else class="flex items-center justify-between gap-4">
                                <div>
                                    <span class="font-medium text-sm">{{ srv.name }}</span>
                                    <span v-if="srv.is_featured" class="ml-2 text-[10px] px-1.5 py-0.5 bg-greige-100 text-greige-700 uppercase">Signature</span>
                                    <p class="text-xs text-greige-500">{{ srv.description }}</p>
                                </div>
                                <div class="flex items-center gap-3 shrink-0">
                                    <span class="font-medium text-sm text-greige-700">{{ srv.price_display }}</span>
                                    <span class="text-xs text-greige-400">{{ srv.duration_display }}</span>
                                    <button type="button" @click="startEditService(srv)" class="text-xs text-greige-600 hover:underline">Sửa</button>
                                    <button type="button" @click="deleteService(srv.id)" class="text-xs text-red-600 hover:underline">Xóa</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Add New Service -->
                <form v-if="categories.length" @submit.prevent="addService" class="border-t border-greige-200 pt-4 space-y-3">
                    <h3 class="text-base font-medium">Thêm dịch vụ mới</h3>
                    <div class="grid sm:grid-cols-4 gap-3">
                        <select v-model="newServiceForm.service_category_id" required class="px-3 py-2 text-sm border border-greige-300">
                            <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                        </select>
                        <input v-model="newServiceForm.name" type="text" required placeholder="Tên dịch vụ" class="px-3 py-2 text-sm border border-greige-300" />
                        <input v-model="newServiceForm.price_display" type="text" placeholder="Giá (VD: $65)" class="px-3 py-2 text-sm border border-greige-300" />
                        <input v-model="newServiceForm.duration_display" type="text" placeholder="Thời gian (VD: 45 min)" class="px-3 py-2 text-sm border border-greige-300" />
                    </div>
                    <div class="flex flex-col sm:flex-row gap-3 items-start sm:items-center">
                        <input v-model="newServiceForm.description" type="text" placeholder="Mô tả dịch vụ..." class="flex-1 w-full px-3 py-2 text-sm border border-greige-300" />
                        <label class="flex items-center gap-1.5 text-xs shrink-0"><input v-model="newServiceForm.is_featured" type="checkbox" /> Signature</label>
                        <button type="submit" class="px-5 py-2 bg-greige-600 text-white text-xs font-medium uppercase shrink-0">Thêm dịch vụ</button>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>

