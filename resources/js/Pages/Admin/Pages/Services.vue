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

// Mode 1: Menu Images Modal (Create & Edit)
const menuImageModalOpen = ref(false);
const editingImgId = ref(null);
const menuImagePreviewUrl = ref('');

const menuImageForm = useForm({
    title: '',
    alt_text: '',
    image_path: '',
    image_file: null,
    sort_order: 1,
    is_active: true,
});

const openCreateMenuImageModal = () => {
    editingImgId.value = null;
    menuImagePreviewUrl.value = '';
    menuImageForm.reset();
    menuImageForm.clearErrors();
    menuImageForm.title = '';
    menuImageForm.alt_text = '';
    menuImageForm.image_path = '';
    menuImageForm.image_file = null;
    menuImageForm.sort_order = (props.menuImages?.length || 0) + 1;
    menuImageForm.is_active = true;
    menuImageModalOpen.value = true;
};

const openEditMenuImageModal = (img) => {
    editingImgId.value = img.id;
    menuImagePreviewUrl.value = img.image_url || '';
    menuImageForm.clearErrors();
    menuImageForm.title = img.title || '';
    menuImageForm.alt_text = img.alt_text || '';
    menuImageForm.image_path = img.image_path || '';
    menuImageForm.image_file = null;
    menuImageForm.sort_order = img.sort_order;
    menuImageForm.is_active = Boolean(img.is_active);
    menuImageModalOpen.value = true;
};

const closeMenuImageModal = () => {
    menuImageModalOpen.value = false;
    editingImgId.value = null;
    menuImageForm.image_file = null;
};

const submitMenuImageModal = () => {
    if (editingImgId.value) {
        menuImageForm
            .transform((data) => ({ ...data, _method: 'put' }))
            .post(`/admin/services/menu-images/${editingImgId.value}`, {
                forceFormData: true,
                preserveScroll: true,
                onSuccess: () => closeMenuImageModal(),
            });
    } else {
        menuImageForm
            .transform((data) => data)
            .post('/admin/services/menu-images', {
                forceFormData: true,
                preserveScroll: true,
                onSuccess: () => closeMenuImageModal(),
            });
    }
};

const menuImageSubmitLabel = computed(() => {
    if (menuImageForm.processing) return 'Đang lưu...';
    return editingImgId.value ? 'Lưu thay đổi' : 'Thêm ảnh Menu';
});

const deleteMenuImage = async (id) => {
    const confirmed = await askConfirm('Xóa ảnh menu này?');
    if (!confirmed) return;
    router.delete(`/admin/services/menu-images/${id}`, { preserveScroll: true });
};

// Mode 2: Categories Modal (Create & Edit)
const categoryModalOpen = ref(false);
const editingCatId = ref(null);

const categoryForm = useForm({
    name: '',
    description: '',
    sort_order: 1,
    is_active: true,
});

const openCreateCategoryModal = () => {
    editingCatId.value = null;
    categoryForm.reset();
    categoryForm.clearErrors();
    categoryForm.name = '';
    categoryForm.description = '';
    categoryForm.sort_order = (props.categories?.length || 0) + 1;
    categoryForm.is_active = true;
    categoryModalOpen.value = true;
};

const openEditCategoryModal = (cat) => {
    editingCatId.value = cat.id;
    categoryForm.clearErrors();
    categoryForm.name = cat.name || '';
    categoryForm.description = cat.description || '';
    categoryForm.sort_order = cat.sort_order;
    categoryForm.is_active = Boolean(cat.is_active);
    categoryModalOpen.value = true;
};

const closeCategoryModal = () => {
    categoryModalOpen.value = false;
    editingCatId.value = null;
};

const submitCategoryModal = () => {
    if (editingCatId.value) {
        categoryForm.put(`/admin/services/categories/${editingCatId.value}`, {
            preserveScroll: true,
            onSuccess: () => closeCategoryModal(),
        });
    } else {
        categoryForm.post('/admin/services/categories', {
            preserveScroll: true,
            onSuccess: () => closeCategoryModal(),
        });
    }
};

const categorySubmitLabel = computed(() => {
    if (categoryForm.processing) return 'Đang lưu...';
    return editingCatId.value ? 'Lưu thay đổi' : 'Thêm danh mục';
});

const deleteCategory = async (id) => {
    const confirmed = await askConfirm('Xóa danh mục này và toàn bộ dịch vụ bên trong?');
    if (!confirmed) return;
    router.delete(`/admin/services/categories/${id}`, { preserveScroll: true });
};

// Mode 2: Services Modal (Create & Edit)
const serviceModalOpen = ref(false);
const editingServiceId = ref(null);

const serviceForm = useForm({
    service_category_id: '',
    name: '',
    description: '',
    price_display: '',
    duration_display: '',
    is_featured: false,
    sort_order: 1,
    is_active: true,
});

const openCreateServiceModal = (categoryId = null) => {
    editingServiceId.value = null;
    serviceForm.reset();
    serviceForm.clearErrors();
    const targetCatId = categoryId || props.categories?.[0]?.id || '';
    const targetCat = props.categories?.find((c) => c.id === targetCatId);
    serviceForm.service_category_id = targetCatId;
    serviceForm.name = '';
    serviceForm.description = '';
    serviceForm.price_display = '';
    serviceForm.duration_display = '';
    serviceForm.is_featured = false;
    serviceForm.sort_order = (targetCat?.services?.length || 0) + 1;
    serviceForm.is_active = true;
    serviceModalOpen.value = true;
};

const openEditServiceModal = (srv) => {
    editingServiceId.value = srv.id;
    serviceForm.clearErrors();
    serviceForm.service_category_id = srv.service_category_id;
    serviceForm.name = srv.name || '';
    serviceForm.description = srv.description || '';
    serviceForm.price_display = srv.price_display || '';
    serviceForm.duration_display = srv.duration_display || '';
    serviceForm.is_featured = Boolean(srv.is_featured);
    serviceForm.sort_order = srv.sort_order;
    serviceForm.is_active = Boolean(srv.is_active);
    serviceModalOpen.value = true;
};

const closeServiceModal = () => {
    serviceModalOpen.value = false;
    editingServiceId.value = null;
};

const submitServiceModal = () => {
    if (editingServiceId.value) {
        serviceForm.put(`/admin/services/items/${editingServiceId.value}`, {
            preserveScroll: true,
            onSuccess: () => closeServiceModal(),
        });
    } else {
        serviceForm.post('/admin/services/items', {
            preserveScroll: true,
            onSuccess: () => closeServiceModal(),
        });
    }
};

const serviceSubmitLabel = computed(() => {
    if (serviceForm.processing) return 'Đang lưu...';
    return editingServiceId.value ? 'Lưu thay đổi' : 'Thêm dịch vụ';
});

const deleteService = async (id) => {
    const confirmed = await askConfirm('Xóa dịch vụ này?');
    if (!confirmed) return;
    router.delete(`/admin/services/items/${id}`, { preserveScroll: true });
};

const onKeydown = (e) => {
    if (e.key !== 'Escape') return;
    if (menuImageModalOpen.value) closeMenuImageModal();
    if (categoryModalOpen.value) closeCategoryModal();
    if (serviceModalOpen.value) closeServiceModal();
};

onMounted(() => document.addEventListener('keydown', onKeydown));
onBeforeUnmount(() => document.removeEventListener('keydown', onKeydown));
</script>

<template>

    <Head title="Chỉnh sửa Trang Services" />

    <AdminLayout>
        <template #header>
            <h1 class="text-xl font-medium text-greige-800">Trang Services</h1>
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
                            <label class="flex items-center gap-2.5 p-3 border cursor-pointer"
                                :class="pageForm.sections.display_mode === 'image' ? 'border-greige-600 bg-greige-50' : 'border-greige-200'">
                                <input v-model="pageForm.sections.display_mode" type="radio" value="image" />
                                <span class="text-sm font-medium">Chỉ Ảnh Menu</span>
                            </label>
                            <label class="flex items-center gap-2.5 p-3 border cursor-pointer"
                                :class="pageForm.sections.display_mode === 'list' ? 'border-greige-600 bg-greige-50' : 'border-greige-200'">
                                <input v-model="pageForm.sections.display_mode" type="radio" value="list" />
                                <span class="text-sm font-medium">Bảng dịch vụ chi tiết</span>
                            </label>
                            <label class="flex items-center gap-2.5 p-3 border cursor-pointer"
                                :class="pageForm.sections.display_mode === 'both' ? 'border-greige-600 bg-greige-50' : 'border-greige-200'">
                                <input v-model="pageForm.sections.display_mode" type="radio" value="both" />
                                <span class="text-sm font-medium">Cả hai chế độ</span>
                            </label>
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                                Nhãn nút "Tất cả" bộ lọc
                            </label>
                            <input v-model="pageForm.sections.all_filter_label" type="text"
                                class="w-full px-3 py-2 text-sm border border-greige-300" />
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                                Closing Heading
                            </label>
                            <input v-model="pageForm.sections.closing_text" type="text"
                                class="w-full px-3 py-2 text-sm border border-greige-300" />
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                                Closing Subtext
                            </label>
                            <input v-model="pageForm.sections.closing_sub" type="text"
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

            <!-- Mode 1: Menu Images Grid -->
            <div class="bg-white border border-greige-200 p-6 space-y-6">
                <div
                    class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-greige-200 pb-4">
                    <h2 class="text-lg font-medium text-greige-800">Chế độ 1: Ảnh Menu</h2>
                    <button type="button" @click="openCreateMenuImageModal"
                        class="inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-greige-600 hover:bg-greige-700 text-white text-xs font-medium uppercase tracking-wider rounded transition-colors shrink-0">
                        <span>+ Thêm ảnh Menu</span>
                    </button>
                </div>

                <div v-if="menuImages.length === 0"
                    class="py-12 text-center border border-dashed border-greige-300 bg-greige-50/50">
                    <p class="text-sm text-greige-500">Chưa có ảnh Menu nào.</p>
                    <button type="button" @click="openCreateMenuImageModal"
                        class="mt-3 px-4 py-2 bg-greige-600 text-white text-xs font-medium uppercase tracking-wider rounded">
                        + Thêm ảnh Menu đầu tiên
                    </button>
                </div>

                <div v-else class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-5">
                    <div v-for="img in menuImages" :key="img.id"
                        class="border border-greige-200 bg-white rounded-md overflow-hidden flex flex-col hover:border-greige-400 transition-colors">
                        <div class="relative aspect-[4/5] bg-greige-50 overflow-hidden">
                            <img :src="img.image_url" :alt="img.alt_text || img.title"
                                class="w-full h-full object-contain" />
                            <div class="absolute top-2.5 left-2.5">
                                <span
                                    class="px-2 py-0.5 text-[11px] font-medium bg-white/95 text-greige-800 rounded shadow-sm border border-greige-200/70">
                                    #{{ img.sort_order }}
                                </span>
                            </div>
                            <div class="absolute top-2.5 right-2.5">
                                <span :class="[
                                    'px-2.5 py-0.5 text-[10px] font-medium uppercase tracking-wider rounded shadow-sm backdrop-blur-sm',
                                    img.is_active
                                        ? 'bg-greige-600/95 text-greige-50'
                                        : 'bg-greige-200/95 text-greige-700 border border-greige-300',
                                ]">
                                    {{ img.is_active ? 'Hiển thị' : 'Đang ẩn' }}
                                </span>
                            </div>
                        </div>

                        <div class="p-4 flex-1 flex flex-col justify-between space-y-3 border-t border-greige-100">
                            <div>
                                <h3 class="font-medium text-sm text-greige-800 truncate">{{ img.title || 'Service Menu'
                                    }}</h3>
                                <p v-if="img.alt_text" class="text-[11px] text-greige-400 mt-1 line-clamp-1">{{
                                    img.alt_text }}
                                </p>
                            </div>

                            <div class="flex items-center gap-2 pt-3 border-t border-greige-100">
                                <button type="button" @click="openEditMenuImageModal(img)"
                                    class="flex-1 py-1.5 text-xs font-medium text-greige-700 border border-greige-300 rounded hover:bg-greige-50 transition-colors">
                                    Chỉnh sửa
                                </button>
                                <button type="button" @click="deleteMenuImage(img.id)"
                                    class="px-3 py-1.5 text-xs font-medium text-red-700 border border-red-200 rounded hover:bg-red-50 transition-colors">
                                    Xóa
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mode 2: Categories & Service Items -->
            <div class="bg-white border border-greige-200 p-6 space-y-6">
                <div
                    class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-greige-200 pb-4">
                    <h2 class="text-lg font-medium text-greige-800">Chế độ 2: Danh mục & Bảng dịch vụ chi tiết</h2>
                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        <button type="button" @click="openCreateCategoryModal"
                            class="inline-flex items-center justify-center px-3.5 py-2 border border-greige-300 bg-white hover:bg-greige-50 text-greige-700 text-xs font-medium uppercase tracking-wider rounded transition-colors">
                            + Thêm danh mục
                        </button>
                        <button v-if="categories.length" type="button" @click="openCreateServiceModal()"
                            class="inline-flex items-center justify-center px-4 py-2 bg-greige-600 hover:bg-greige-700 text-white text-xs font-medium uppercase tracking-wider rounded transition-colors">
                            + Thêm dịch vụ
                        </button>
                    </div>
                </div>

                <div v-if="categories.length === 0"
                    class="py-12 text-center border border-dashed border-greige-300 bg-greige-50/50">
                    <p class="text-sm text-greige-500">Chưa có danh mục dịch vụ nào.</p>
                    <button type="button" @click="openCreateCategoryModal"
                        class="mt-3 px-4 py-2 bg-greige-600 text-white text-xs font-medium uppercase tracking-wider rounded">
                        + Tạo danh mục đầu tiên
                    </button>
                </div>

                <div v-else class="space-y-5">
                    <div v-for="cat in categories" :key="cat.id"
                        class="border border-greige-200 rounded-md overflow-hidden">
                        <div
                            class="bg-greige-50/80 px-5 py-4 border-b border-greige-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="space-y-1">
                                <div class="flex items-center gap-2.5 flex-wrap">
                                    <span
                                        class="px-2 py-0.5 text-[11px] font-medium bg-white border border-greige-200 text-greige-700 rounded">
                                        #{{ cat.sort_order }}
                                    </span>
                                    <h3 class="text-base font-medium text-greige-800">{{ cat.name }}</h3>
                                    <span :class="[
                                        'px-2 py-0.5 text-[10px] font-medium uppercase tracking-wider rounded',
                                        cat.is_active
                                            ? 'bg-greige-600/95 text-greige-50'
                                            : 'bg-greige-200 text-greige-700 border border-greige-300',
                                    ]">
                                        {{ cat.is_active ? 'Hiển thị' : 'Đang ẩn' }}
                                    </span>
                                </div>
                                <p v-if="cat.description" class="text-xs text-greige-500">{{ cat.description }}</p>
                            </div>

                            <div class="flex flex-wrap items-center gap-2 shrink-0">
                                <button type="button" @click="openCreateServiceModal(cat.id)"
                                    class="px-3 py-1.5 text-xs font-medium bg-white border border-greige-300 text-greige-700 rounded hover:bg-greige-100">
                                    + Dịch vụ
                                </button>
                                <button type="button" @click="openEditCategoryModal(cat)"
                                    class="px-3 py-1.5 text-xs font-medium bg-white border border-greige-300 text-greige-700 rounded hover:bg-greige-100">
                                    Sửa danh mục
                                </button>
                                <button type="button" @click="deleteCategory(cat.id)"
                                    class="px-3 py-1.5 text-xs font-medium bg-white border border-red-200 text-red-700 rounded hover:bg-red-50">
                                    Xóa
                                </button>
                            </div>
                        </div>

                        <div class="p-4 bg-white">
                            <p v-if="!cat.services || cat.services.length === 0"
                                class="text-xs text-greige-400 text-center py-4">
                                Chưa có dịch vụ nào trong danh mục này.
                            </p>

                            <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
                                <div v-for="srv in cat.services" :key="srv.id"
                                    class="border border-greige-200 rounded-md p-4 flex flex-col justify-between space-y-3 hover:border-greige-400 transition-colors">
                                    <div class="space-y-1.5">
                                        <div class="flex items-start justify-between gap-3">
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <h4 class="font-medium text-sm text-greige-800">{{ srv.name }}</h4>
                                                <span v-if="srv.is_featured"
                                                    class="px-2 py-0.5 text-[10px] font-medium uppercase tracking-wider bg-greige-100 text-greige-700 border border-greige-200 rounded">
                                                    Signature
                                                </span>
                                                <span v-if="!srv.is_active"
                                                    class="px-2 py-0.5 text-[10px] font-medium uppercase tracking-wider bg-greige-200 text-greige-700 rounded">
                                                    Đang ẩn
                                                </span>
                                            </div>
                                            <div class="text-right shrink-0">
                                                <span v-if="srv.price_display"
                                                    class="block text-sm font-medium text-greige-700">
                                                    {{ srv.price_display }}
                                                </span>
                                                <span v-if="srv.duration_display"
                                                    class="block text-[11px] text-greige-400">
                                                    {{ srv.duration_display }}
                                                </span>
                                            </div>
                                        </div>

                                        <p v-if="srv.description" class="text-xs text-greige-500 line-clamp-2">
                                            {{ srv.description }}
                                        </p>
                                    </div>

                                    <div class="flex items-center gap-2 pt-2.5 border-t border-greige-100">
                                        <button type="button" @click="openEditServiceModal(srv)"
                                            class="flex-1 py-1.5 text-xs font-medium text-greige-700 border border-greige-300 rounded hover:bg-greige-50 transition-colors">
                                            Chỉnh sửa
                                        </button>
                                        <button type="button" @click="deleteService(srv.id)"
                                            class="px-3 py-1.5 text-xs font-medium text-red-700 border border-red-200 rounded hover:bg-red-50 transition-colors">
                                            Xóa
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Popup Modal: Add / Edit Menu Image -->
        <div v-if="menuImageModalOpen"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-greige-900/50 backdrop-blur-sm"
            @click.self="closeMenuImageModal">
            <div
                class="bg-white border border-greige-200 rounded-md shadow-xl w-full max-w-2xl max-h-[90vh] flex flex-col overflow-hidden">
                <div class="px-6 py-4 border-b border-greige-200 flex items-center justify-between shrink-0">
                    <h3 class="text-lg font-medium text-greige-800">
                        {{ editingImgId ? 'Chỉnh sửa ảnh Menu' : 'Thêm ảnh Menu mới' }}
                    </h3>
                    <button type="button" @click="closeMenuImageModal"
                        class="text-greige-400 hover:text-greige-800 text-2xl leading-none" aria-label="Đóng">
                        &times;
                    </button>
                </div>

                <form @submit.prevent="submitMenuImageModal" class="p-6 overflow-y-auto space-y-4">
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                                Tiêu đề
                            </label>
                            <input v-model="menuImageForm.title" type="text"
                                placeholder="VD: Greige Studio Service Menu"
                                class="w-full px-3 py-2 text-sm border border-greige-300 rounded focus:outline-none focus:border-greige-600" />
                        </div>

                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                                Alt text (Mô tả ảnh cho SEO)
                            </label>
                            <input v-model="menuImageForm.alt_text" type="text" placeholder="Mô tả nội dung ảnh menu..."
                                class="w-full px-3 py-2 text-sm border border-greige-300 rounded focus:outline-none focus:border-greige-600" />
                        </div>

                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                                Thứ tự
                            </label>
                            <input v-model.number="menuImageForm.sort_order" type="number" min="0"
                                class="w-full px-3 py-2 text-sm border border-greige-300 rounded focus:outline-none focus:border-greige-600" />
                        </div>

                        <label
                            class="flex items-center gap-2 text-xs font-medium text-greige-700 sm:pt-6 cursor-pointer">
                            <input v-model="menuImageForm.is_active" type="checkbox"
                                class="rounded border-greige-300 text-greige-600" />
                            Hiển thị trên web
                        </label>
                    </div>

                    <ImageUploadField label="Ảnh Menu" v-model="menuImageForm.image_path"
                        :preview-url="menuImagePreviewUrl" :file="menuImageForm.image_file"
                        @update:file="(f) => (menuImageForm.image_file = f)"
                        :error="menuImageForm.errors.image_file || menuImageForm.errors.image_path" />

                    <div class="pt-4 border-t border-greige-200 flex items-center justify-end gap-2">
                        <button type="button" @click="closeMenuImageModal"
                            class="px-4 py-2 text-xs font-medium border border-greige-300 rounded text-greige-700 hover:bg-greige-50">
                            Hủy
                        </button>
                        <button type="submit" :disabled="menuImageForm.processing"
                            class="px-5 py-2 bg-greige-600 hover:bg-greige-700 text-white text-xs font-medium uppercase tracking-wider rounded disabled:opacity-50">
                            {{ menuImageSubmitLabel }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Popup Modal: Add / Edit Service Category -->
        <div v-if="categoryModalOpen"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-greige-900/50 backdrop-blur-sm"
            @click.self="closeCategoryModal">
            <div
                class="bg-white border border-greige-200 rounded-md shadow-xl w-full max-w-lg max-h-[90vh] flex flex-col overflow-hidden">
                <div class="px-6 py-4 border-b border-greige-200 flex items-center justify-between shrink-0">
                    <h3 class="text-lg font-medium text-greige-800">
                        {{ editingCatId ? 'Chỉnh sửa danh mục' : 'Thêm danh mục mới' }}
                    </h3>
                    <button type="button" @click="closeCategoryModal"
                        class="text-greige-400 hover:text-greige-800 text-2xl leading-none" aria-label="Đóng">
                        &times;
                    </button>
                </div>

                <form @submit.prevent="submitCategoryModal" class="p-6 overflow-y-auto space-y-4">
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                            Tên danh mục *
                        </label>
                        <input v-model="categoryForm.name" type="text" required placeholder="VD: Manicures"
                            class="w-full px-3 py-2 text-sm border border-greige-300 rounded focus:outline-none focus:border-greige-600" />
                        <p v-if="categoryForm.errors.name" class="text-xs text-red-600 mt-1">{{ categoryForm.errors.name
                            }}</p>
                    </div>

                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                            Mô tả danh mục
                        </label>
                        <textarea v-model="categoryForm.description" rows="3"
                            placeholder="Mô tả ngắn về nhóm dịch vụ..."
                            class="w-full px-3 py-2 text-sm border border-greige-300 rounded focus:outline-none focus:border-greige-600" />
                    </div>

                    <div class="grid grid-cols-2 gap-4 items-end">
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                                Thứ tự
                            </label>
                            <input v-model.number="categoryForm.sort_order" type="number" min="0"
                                class="w-full px-3 py-2 text-sm border border-greige-300 rounded focus:outline-none focus:border-greige-600" />
                        </div>

                        <label
                            class="flex items-center gap-2 text-xs font-medium text-greige-700 pb-2.5 cursor-pointer">
                            <input v-model="categoryForm.is_active" type="checkbox"
                                class="rounded border-greige-300 text-greige-600" />
                            Hiển thị trên web
                        </label>
                    </div>

                    <div class="pt-4 border-t border-greige-200 flex items-center justify-end gap-2">
                        <button type="button" @click="closeCategoryModal"
                            class="px-4 py-2 text-xs font-medium border border-greige-300 rounded text-greige-700 hover:bg-greige-50">
                            Hủy
                        </button>
                        <button type="submit" :disabled="categoryForm.processing"
                            class="px-5 py-2 bg-greige-600 hover:bg-greige-700 text-white text-xs font-medium uppercase tracking-wider rounded disabled:opacity-50">
                            {{ categorySubmitLabel }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Popup Modal: Add / Edit Service Item -->
        <div v-if="serviceModalOpen"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-greige-900/50 backdrop-blur-sm"
            @click.self="closeServiceModal">
            <div
                class="bg-white border border-greige-200 rounded-md shadow-xl w-full max-w-xl max-h-[90vh] flex flex-col overflow-hidden">
                <div class="px-6 py-4 border-b border-greige-200 flex items-center justify-between shrink-0">
                    <h3 class="text-lg font-medium text-greige-800">
                        {{ editingServiceId ? 'Chỉnh sửa dịch vụ' : 'Thêm dịch vụ mới' }}
                    </h3>
                    <button type="button" @click="closeServiceModal"
                        class="text-greige-400 hover:text-greige-800 text-2xl leading-none" aria-label="Đóng">
                        &times;
                    </button>
                </div>

                <form @submit.prevent="submitServiceModal" class="p-6 overflow-y-auto space-y-4">
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                                Danh mục *
                            </label>
                            <select v-model="serviceForm.service_category_id" required
                                class="w-full px-3 py-2 text-sm border border-greige-300 rounded bg-white focus:outline-none focus:border-greige-600">
                                <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                            </select>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                                Tên dịch vụ *
                            </label>
                            <input v-model="serviceForm.name" type="text" required placeholder="VD: Soft Gel Manicure"
                                class="w-full px-3 py-2 text-sm border border-greige-300 rounded focus:outline-none focus:border-greige-600" />
                            <p v-if="serviceForm.errors.name" class="text-xs text-red-600 mt-1">{{
                                serviceForm.errors.name }}
                            </p>
                        </div>

                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                                Giá hiển thị
                            </label>
                            <input v-model="serviceForm.price_display" type="text" placeholder="VD: $55"
                                class="w-full px-3 py-2 text-sm border border-greige-300 rounded focus:outline-none focus:border-greige-600" />
                        </div>

                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                                Thời gian
                            </label>
                            <input v-model="serviceForm.duration_display" type="text" placeholder="VD: 50 min"
                                class="w-full px-3 py-2 text-sm border border-greige-300 rounded focus:outline-none focus:border-greige-600" />
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                                Mô tả dịch vụ
                            </label>
                            <textarea v-model="serviceForm.description" rows="3" placeholder="Mô tả chi tiết dịch vụ..."
                                class="w-full px-3 py-2 text-sm border border-greige-300 rounded focus:outline-none focus:border-greige-600" />
                        </div>

                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">
                                Thứ tự
                            </label>
                            <input v-model.number="serviceForm.sort_order" type="number" min="0"
                                class="w-full px-3 py-2 text-sm border border-greige-300 rounded focus:outline-none focus:border-greige-600" />
                        </div>

                        <div class="flex flex-wrap items-center gap-4 sm:pt-6">
                            <label class="flex items-center gap-2 text-xs font-medium text-greige-700 cursor-pointer">
                                <input v-model="serviceForm.is_featured" type="checkbox"
                                    class="rounded border-greige-300 text-greige-600" />
                                Signature
                            </label>
                            <label class="flex items-center gap-2 text-xs font-medium text-greige-700 cursor-pointer">
                                <input v-model="serviceForm.is_active" type="checkbox"
                                    class="rounded border-greige-300 text-greige-600" />
                                Hiển thị
                            </label>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-greige-200 flex items-center justify-end gap-2">
                        <button type="button" @click="closeServiceModal"
                            class="px-4 py-2 text-xs font-medium border border-greige-300 rounded text-greige-700 hover:bg-greige-50">
                            Hủy
                        </button>
                        <button type="submit" :disabled="serviceForm.processing"
                            class="px-5 py-2 bg-greige-600 hover:bg-greige-700 text-white text-xs font-medium uppercase tracking-wider rounded disabled:opacity-50">
                            {{ serviceSubmitLabel }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>
