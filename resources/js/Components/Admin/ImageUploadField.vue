<script setup>
import { computed, ref, watch } from 'vue';

const props = defineProps({
    label: { type: String, default: 'Hình ảnh' },
    modelValue: { type: String, default: '' },
    previewUrl: { type: String, default: '' },
    file: { type: [Object, File, null], default: null },
    accept: { type: String, default: 'image/jpeg,image/png,image/webp,image/svg+xml' },
    error: { type: String, default: '' },
    hint: { type: String, default: 'Tải ảnh từ máy hoặc nhập đường dẫn/URL.' },
});

const emit = defineEmits(['update:modelValue', 'update:file']);

const localPreview = ref('');
const fileInput = ref(null);

watch(
    () => props.file,
    (newFile) => {
        if (localPreview.value) {
            URL.revokeObjectURL(localPreview.value);
            localPreview.value = '';
        }
        if (newFile instanceof File) {
            localPreview.value = URL.createObjectURL(newFile);
        }
    }
);

const displayPreview = computed(() => {
    if (localPreview.value) return localPreview.value;
    if (props.modelValue && (props.modelValue.startsWith('http') || props.modelValue.startsWith('/'))) {
        return props.modelValue;
    }
    if (props.previewUrl) return props.previewUrl;
    if (props.modelValue) return `/storage/${props.modelValue}`;
    return '';
});

const onFileChange = (event) => {
    const selected = event.target.files?.[0] || null;
    emit('update:file', selected);
};

const clearFile = () => {
    if (fileInput.value) {
        fileInput.value.value = '';
    }
    emit('update:file', null);
};
</script>

<template>
    <div class="space-y-2">
        <label class="block text-xs font-medium uppercase tracking-wider text-greige-700">
            {{ label }}
        </label>

        <div class="flex flex-col sm:flex-row gap-4 items-start bg-greige-50 p-3 rounded-md border border-greige-200">
            <div
                class="w-28 h-20 rounded border border-greige-200 bg-white overflow-hidden flex items-center justify-center shrink-0">
                <img v-if="displayPreview" :src="displayPreview" alt="Preview" class="w-full h-full object-contain" />
                <span v-else class="text-[11px] text-greige-400">Chưa có ảnh</span>
            </div>

            <div class="flex-1 w-full space-y-2">
                <div class="flex flex-wrap items-center gap-2">
                    <input ref="fileInput" type="file" :accept="accept" @change="onFileChange"
                        class="block w-full text-xs text-greige-700 file:mr-3 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-xs file:font-medium file:bg-greige-600 file:text-white hover:file:bg-greige-700 cursor-pointer" />
                    <button v-if="file" type="button" @click="clearFile" class="text-xs text-red-600 hover:underline">
                        Hủy file đã chọn
                    </button>
                </div>

                <input type="text" :value="modelValue" @input="emit('update:modelValue', $event.target.value)"
                    placeholder="Đường dẫn storage hoặc URL ảnh..."
                    class="w-full px-3 py-1.5 text-xs bg-white border border-greige-300 rounded focus:outline-none focus:border-greige-600" />
                <p class="text-[11px] text-greige-500">{{ hint }}</p>
            </div>
        </div>

        <p v-if="error" class="text-xs text-red-600">{{ error }}</p>
    </div>
</template>
