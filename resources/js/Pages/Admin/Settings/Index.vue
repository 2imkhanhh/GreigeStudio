<script setup>
import { ref } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import ImageUploadField from '@/Components/Admin/ImageUploadField.vue';
import { useConfirm } from '@/composables/useConfirm';

const { askConfirm } = useConfirm();

const props = defineProps({
    settings: Object,
    navigationItems: Array,
});

const activeTab = ref('branding');

const getVal = (key) => props.settings?.[key]?.value || '';

const settingsForm = useForm({
    values: {
        site_name: getVal('site_name'),
        tagline: getVal('tagline'),
        location_short: getVal('location_short'),
        logo_light: getVal('logo_light'),
        logo_dark: getVal('logo_dark'),
        address_line: getVal('address_line'),
        address_sub: getVal('address_sub'),
        phone_display: getVal('phone_display'),
        email: getVal('email'),
        hours_line_1: getVal('hours_line_1'),
        hours_line_2: getVal('hours_line_2'),
        hours_short: getVal('hours_short'),
        google_maps_url: getVal('google_maps_url'),
        google_maps_embed_url: getVal('google_maps_embed_url'),
        google_maps_title: getVal('google_maps_title'),
        footer_subnote: getVal('footer_subnote'),
        footer_nav_title: getVal('footer_nav_title'),
        footer_info_title: getVal('footer_info_title'),
        copyright_text: getVal('copyright_text'),
    },
    logo_light_file: null,
    logo_dark_file: null,
});

const saveSettings = () => {
    settingsForm
        .transform((data) => ({ ...data, _method: 'put' }))
        .post('/admin/settings', {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => {
                settingsForm.logo_light_file = null;
                settingsForm.logo_dark_file = null;
            },
        });
};

// Navigation CRUD
const newNavForm = useForm({
    label: '',
    url: '',
    open_in_new_tab: false,
    show_in_header: true,
    show_in_footer: true,
    sort_order: (props.navigationItems?.length || 0) + 1,
    is_active: true,
});

const editingNavId = ref(null);
const editNavForm = useForm({
    label: '',
    url: '',
    open_in_new_tab: false,
    show_in_header: true,
    show_in_footer: true,
    sort_order: 0,
    is_active: true,
});

const addNav = () => {
    newNavForm.post('/admin/navigation', {
        preserveScroll: true,
        onSuccess: () => newNavForm.reset('label', 'url'),
    });
};

const startEditNav = (item) => {
    editingNavId.value = item.id;
    editNavForm.label = item.label;
    editNavForm.url = item.url;
    editNavForm.open_in_new_tab = item.open_in_new_tab;
    editNavForm.show_in_header = item.show_in_header;
    editNavForm.show_in_footer = item.show_in_footer;
    editNavForm.sort_order = item.sort_order;
    editNavForm.is_active = item.is_active;
};

const saveEditNav = (id) => {
    editNavForm.put(`/admin/navigation/${id}`, {
        preserveScroll: true,
        onSuccess: () => (editingNavId.value = null),
    });
};

const deleteNav = async (id) => {
    const confirmed = await askConfirm('Xóa mục menu này?');
    if (!confirmed) return;
    router.delete(`/admin/navigation/${id}`, { preserveScroll: true });
};

const tabs = [
    { id: 'branding', label: 'Thương hiệu & Logo' },
    { id: 'contact', label: 'Liên hệ & Giờ mở cửa' },
    { id: 'maps', label: 'Google Maps' },
    { id: 'footer', label: 'Footer' },
    { id: 'navigation', label: 'Menu điều hướng' },
];
</script>

<template>

    <Head title="Cài đặt chung" />

    <AdminLayout>
        <template #header>
            <h1 class="text-xl font-medium text-greige-800">Cài đặt chung</h1>
        </template>

        <div class="space-y-6">
            <!-- Tabs -->
            <div class="flex flex-wrap gap-2">
                <button v-for="tab in tabs" :key="tab.id" type="button" @click="activeTab = tab.id" :class="[
                    'px-4 py-2 text-xs font-medium uppercase tracking-wider rounded transition-colors',
                    activeTab === tab.id
                        ? 'bg-greige-600 text-white'
                        : 'bg-white border border-greige-200 text-greige-700 hover:bg-greige-100',
                ]">
                    {{ tab.label }}
                </button>
            </div>

            <!-- Settings Form -->
            <form v-if="activeTab !== 'navigation'" @submit.prevent="saveSettings"
                class="bg-white border border-greige-200 p-6 space-y-6">
                <!-- Tab: Branding -->
                <div v-show="activeTab === 'branding'" class="space-y-5">
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Tên
                                Studio</label>
                            <input v-model="settingsForm.values.site_name" type="text"
                                class="w-full px-3 py-2 text-sm border border-greige-300" />
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Địa
                                điểm
                                ngắn</label>
                            <input v-model="settingsForm.values.location_short" type="text"
                                class="w-full px-3 py-2 text-sm border border-greige-300" />
                        </div>
                        <div class="sm:col-span-2">
                            <label
                                class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Tagline</label>
                            <input v-model="settingsForm.values.tagline" type="text"
                                class="w-full px-3 py-2 text-sm border border-greige-300" />
                        </div>
                    </div>

                    <div class="grid md:grid-cols-2 gap-6">
                        <ImageUploadField label="Logo 1 (Hero & Footer)" v-model="settingsForm.values.logo_light"
                            :preview-url="settings?.logo_light?.preview_url" :file="settingsForm.logo_light_file"
                            @update:file="(f) => (settingsForm.logo_light_file = f)"
                            :error="settingsForm.errors.logo_light_file" />
                        <ImageUploadField label="Logo 2 (Header & Mobile Drawer)"
                            v-model="settingsForm.values.logo_dark" :preview-url="settings?.logo_dark?.preview_url"
                            :file="settingsForm.logo_dark_file" @update:file="(f) => (settingsForm.logo_dark_file = f)"
                            :error="settingsForm.errors.logo_dark_file" />
                    </div>
                </div>

                <!-- Tab: Contact & Hours -->
                <div v-show="activeTab === 'contact'" class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Địa chỉ
                            chính</label>
                        <input v-model="settingsForm.values.address_line" type="text"
                            class="w-full px-3 py-2 text-sm border border-greige-300" />
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Địa chỉ
                            phụ / Khu
                            vực</label>
                        <input v-model="settingsForm.values.address_sub" type="text"
                            class="w-full px-3 py-2 text-sm border border-greige-300" />
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Số điện
                            thoại</label>
                        <input v-model="settingsForm.values.phone_display" type="text" placeholder="(925) 837-1471"
                            class="w-full px-3 py-2 text-sm border border-greige-300" />
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Email
                            Studio</label>
                        <input v-model="settingsForm.values.email" type="email"
                            class="w-full px-3 py-2 text-sm border border-greige-300" />
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Giờ mở
                            cửa (dòng
                            1)</label>
                        <input v-model="settingsForm.values.hours_line_1" type="text"
                            class="w-full px-3 py-2 text-sm border border-greige-300" />
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Giờ mở
                            cửa (dòng
                            2)</label>
                        <input v-model="settingsForm.values.hours_line_2" type="text"
                            class="w-full px-3 py-2 text-sm border border-greige-300" />
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Giờ mở
                            cửa rút
                            gọn (Mobile Drawer)</label>
                        <input v-model="settingsForm.values.hours_short" type="text"
                            class="w-full px-3 py-2 text-sm border border-greige-300" />
                    </div>
                </div>

                <!-- Tab: Maps -->
                <div v-show="activeTab === 'maps'" class="space-y-4">
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Link
                            Google Maps
                            (Open in Google Maps)</label>
                        <input v-model="settingsForm.values.google_maps_url" type="url"
                            class="w-full px-3 py-2 text-sm border border-greige-300" />
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">URL nhúng
                            iframe
                            Google Maps</label>
                        <textarea v-model="settingsForm.values.google_maps_embed_url" rows="3"
                            class="w-full px-3 py-2 text-sm border border-greige-300" />
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Tiêu đề
                            iframe
                            (Title)</label>
                        <input v-model="settingsForm.values.google_maps_title" type="text"
                            class="w-full px-3 py-2 text-sm border border-greige-300" />
                    </div>
                </div>

                <!-- Tab: Footer -->
                <div v-show="activeTab === 'footer'" class="grid sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Mô tả
                            ngắn ở
                            Footer</label>
                        <textarea v-model="settingsForm.values.footer_subnote" rows="3"
                            class="w-full px-3 py-2 text-sm border border-greige-300" />
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Tiêu đề
                            cột
                            Navigation</label>
                        <input v-model="settingsForm.values.footer_nav_title" type="text"
                            class="w-full px-3 py-2 text-sm border border-greige-300" />
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Tiêu đề
                            cột
                            Studio Info</label>
                        <input v-model="settingsForm.values.footer_info_title" type="text"
                            class="w-full px-3 py-2 text-sm border border-greige-300" />
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Dòng bản
                            quyền
                            (Copyright)</label>
                        <input v-model="settingsForm.values.copyright_text" type="text"
                            class="w-full px-3 py-2 text-sm border border-greige-300" />
                    </div>
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit" :disabled="settingsForm.processing"
                        class="px-6 py-2.5 bg-greige-600 hover:bg-greige-700 text-white text-xs font-medium uppercase tracking-wider disabled:opacity-50">
                        {{ settingsForm.processing ? 'Đang lưu...' : 'Lưu' }}
                    </button>
                </div>
            </form>

            <!-- Tab: Navigation -->
            <div v-show="activeTab === 'navigation'" class="space-y-6">
                <div class="bg-white border border-greige-200 p-6">
                    <h2 class="text-lg font-medium text-greige-800 mb-4">Danh sách Menu điều hướng</h2>
                    <div class="divide-y divide-greige-200">
                        <div v-for="item in navigationItems" :key="item.id" class="py-3">
                            <div v-if="editingNavId === item.id" class="grid sm:grid-cols-6 gap-3 items-center">
                                <input v-model="editNavForm.label" type="text" placeholder="Nhãn"
                                    class="px-2.5 py-1.5 text-sm border border-greige-300" />
                                <input v-model="editNavForm.url" type="text" placeholder="URL"
                                    class="sm:col-span-2 px-2.5 py-1.5 text-sm border border-greige-300" />
                                <input v-model.number="editNavForm.sort_order" type="number"
                                    class="px-2.5 py-1.5 text-sm border border-greige-300" />
                                <div class="flex flex-wrap gap-2 text-xs">
                                    <label class="flex items-center gap-1"><input v-model="editNavForm.show_in_header"
                                            type="checkbox" /> Header</label>
                                    <label class="flex items-center gap-1"><input v-model="editNavForm.show_in_footer"
                                            type="checkbox" /> Footer</label>
                                    <label class="flex items-center gap-1"><input v-model="editNavForm.is_active"
                                            type="checkbox" /> Bật</label>
                                </div>
                                <div class="flex gap-2 justify-end">
                                    <button type="button" @click="saveEditNav(item.id)"
                                        class="px-3 py-1 bg-greige-600 text-white text-xs rounded">Lưu</button>
                                    <button type="button" @click="editingNavId = null"
                                        class="px-3 py-1 border border-greige-300 text-xs rounded">Hủy</button>
                                </div>
                            </div>

                            <div v-else class="flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <span class="font-medium text-sm text-greige-800">{{ item.label }}</span>
                                    <span class="ml-2 text-xs text-greige-500">{{ item.url }}</span>
                                    <span class="ml-2 text-[11px] px-2 py-0.5 bg-greige-100 rounded">#{{ item.sort_order
                                    }}</span>
                                    <span v-if="!item.is_active"
                                        class="ml-2 text-[11px] px-2 py-0.5 bg-red-50 text-red-700 rounded">Đã ẩn</span>
                                </div>
                                <div class="flex items-center gap-2 text-xs">
                                    <span class="text-greige-400">
                                        {{ [item.show_in_header ? 'Header' : '', item.show_in_footer ? 'Footer' :
                                            ''].filter(Boolean).join(' & ') }}
                                    </span>
                                    <button type="button" @click="startEditNav(item)"
                                        class="px-3 py-1 border border-greige-300 rounded hover:bg-greige-50">Sửa</button>
                                    <button type="button" @click="deleteNav(item.id)"
                                        class="px-3 py-1 border border-red-200 text-red-700 rounded hover:bg-red-50">Xóa</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <form @submit.prevent="addNav" class="bg-white border border-greige-200 p-6 space-y-4">
                    <h3 class="text-base font-medium text-greige-800">Thêm mục Menu mới</h3>
                    <div class="grid sm:grid-cols-4 gap-3">
                        <input v-model="newNavForm.label" type="text" required placeholder="Nhãn hiển thị (VD: Booking)"
                            class="px-3 py-2 text-sm border border-greige-300" />
                        <input v-model="newNavForm.url" type="text" required
                            placeholder="Đường dẫn (/... hoặc https://...)"
                            class="sm:col-span-2 px-3 py-2 text-sm border border-greige-300" />
                        <input v-model.number="newNavForm.sort_order" type="number" placeholder="Thứ tự"
                            class="px-3 py-2 text-sm border border-greige-300" />
                    </div>
                    <div class="flex flex-wrap items-center gap-4 text-xs">
                        <label class="flex items-center gap-1.5"><input v-model="newNavForm.show_in_header"
                                type="checkbox" />
                            Hiện ở Header</label>
                        <label class="flex items-center gap-1.5"><input v-model="newNavForm.show_in_footer"
                                type="checkbox" />
                            Hiện ở Footer</label>
                        <label class="flex items-center gap-1.5"><input v-model="newNavForm.open_in_new_tab"
                                type="checkbox" />
                            Mở tab mới</label>
                        <label class="flex items-center gap-1.5"><input v-model="newNavForm.is_active"
                                type="checkbox" /> Kích
                            hoạt</label>
                    </div>
                    <button type="submit" :disabled="newNavForm.processing"
                        class="px-5 py-2 bg-greige-600 text-white text-xs font-medium uppercase tracking-wider">
                        Thêm mục Menu
                    </button>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>
