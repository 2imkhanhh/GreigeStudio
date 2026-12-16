<script setup>
import { useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import PageMetaBannerForm from '@/Components/Admin/PageMetaBannerForm.vue';

const props = defineProps({
    page: Object,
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
        info_eyebrow: sec.info_eyebrow || '',
        info_heading: sec.info_heading || '',
        directions_cta_label: sec.directions_cta_label || '',
        form_title: sec.form_title || '',
        form_note: sec.form_note || '',
        form_submit_label: sec.form_submit_label || '',
        map_heading: sec.map_heading || '',
    },
});

const savePage = () => {
    pageForm
        .transform((data) => ({ ...data, _method: 'put' }))
        .post('/admin/pages/contact', {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => (pageForm.banner_image_file = null),
        });
};
</script>

<template>
    <Head title="Chỉnh sửa Trang Contact" />

    <AdminLayout>
        <template #header>
            <h1 class="text-xl font-medium text-greige-800">Trang Contact</h1>
        </template>

        <form @submit.prevent="savePage" class="space-y-6">
            <PageMetaBannerForm :form="pageForm" :banner-preview-url="page.banner_image_url" />

            <div class="bg-white border border-greige-200 p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-greige-200 pb-3">
                    <h2 class="text-lg font-medium text-greige-800">Nội dung khối Thông tin & Form</h2>
                    <div class="flex items-center gap-4">
                        <Link href="/admin/settings?tab=mail" class="text-xs text-greige-600 hover:underline">
                            Cấu hình Email nhận thông báo →
                        </Link>
                        <Link href="/admin/settings" class="text-xs text-greige-600 hover:underline">
                            Sửa Địa chỉ / SĐT / Email / Bản đồ tại Cài đặt chung →
                        </Link>
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Studio Details Eyebrow</label>
                        <input v-model="pageForm.sections.info_eyebrow" type="text" class="w-full px-3 py-2 text-sm border border-greige-300" />
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Studio Details Heading</label>
                        <input v-model="pageForm.sections.info_heading" type="text" class="w-full px-3 py-2 text-sm border border-greige-300" />
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Nhãn nút Google Maps</label>
                        <input v-model="pageForm.sections.directions_cta_label" type="text" class="w-full px-3 py-2 text-sm border border-greige-300" />
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Tiêu đề phần Bản đồ</label>
                        <input v-model="pageForm.sections.map_heading" type="text" class="w-full px-3 py-2 text-sm border border-greige-300" />
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Tiêu đề Form</label>
                        <input v-model="pageForm.sections.form_title" type="text" class="w-full px-3 py-2 text-sm border border-greige-300" />
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Nhãn nút Gửi Form</label>
                        <input v-model="pageForm.sections.form_submit_label" type="text" class="w-full px-3 py-2 text-sm border border-greige-300" />
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Ghi chú dưới tiêu đề Form</label>
                        <input v-model="pageForm.sections.form_note" type="text" class="w-full px-3 py-2 text-sm border border-greige-300" />
                    </div>
                </div>

                <div class="pt-4 border-t border-greige-200 flex justify-end">
                    <button type="submit" :disabled="pageForm.processing" class="px-6 py-2.5 bg-greige-600 hover:bg-greige-700 text-white text-xs font-medium uppercase tracking-wider disabled:opacity-50">
                        {{ pageForm.processing ? 'Đang lưu...' : 'Lưu' }}
                    </button>
                </div>
            </div>
        </form>
    </AdminLayout>
</template>

