<script setup>
import ImageUploadField from './ImageUploadField.vue';

defineProps({
    form: { type: Object, required: true },
    showBanner: { type: Boolean, default: true },
    bannerPreviewUrl: { type: String, default: '' },
});
</script>

<template>
    <div class="bg-white border border-greige-200 p-6 space-y-5">
        <h2 class="text-lg font-medium text-greige-800 border-b border-greige-200 pb-3">
            SEO {{ showBanner ? '& Banner đầu trang' : 'Meta Tags' }}
        </h2>

        <div class="grid sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Meta Title</label>
                <input
                    v-model="form.meta_title"
                    type="text"
                    required
                    class="w-full px-3 py-2 text-sm border border-greige-300 focus:outline-none focus:border-greige-600"
                />
                <p v-if="form.errors.meta_title" class="text-xs text-red-600 mt-1">{{ form.errors.meta_title }}</p>
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Meta Description</label>
                <textarea
                    v-model="form.meta_description"
                    rows="2"
                    class="w-full px-3 py-2 text-sm border border-greige-300 focus:outline-none focus:border-greige-600"
                />
            </div>

            <template v-if="showBanner">
                <div>
                    <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Banner Eyebrow</label>
                    <input
                        v-model="form.banner_eyebrow"
                        type="text"
                        class="w-full px-3 py-2 text-sm border border-greige-300 focus:outline-none focus:border-greige-600"
                    />
                </div>
                <div>
                    <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Banner Title (H1)</label>
                    <input
                        v-model="form.banner_title"
                        type="text"
                        class="w-full px-3 py-2 text-sm border border-greige-300 focus:outline-none focus:border-greige-600"
                    />
                </div>
                <div class="sm:col-span-2">
                    <ImageUploadField
                        label="Ảnh nền Banner"
                        v-model="form.banner_image"
                        :preview-url="bannerPreviewUrl"
                        :file="form.banner_image_file"
                        @update:file="(f) => (form.banner_image_file = f)"
                        :error="form.errors.banner_image_file"
                    />
                </div>
            </template>
        </div>
    </div>
</template>

