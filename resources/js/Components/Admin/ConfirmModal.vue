<script setup>
import { onBeforeUnmount, onMounted } from 'vue';
import { useConfirm } from '@/composables/useConfirm';

const { confirmState, resolveConfirm } = useConfirm();

const onKeydown = (e) => {
    if (e.key === 'Escape' && confirmState.open) {
        resolveConfirm(false);
    }
};

onMounted(() => document.addEventListener('keydown', onKeydown));
onBeforeUnmount(() => document.removeEventListener('keydown', onKeydown));
</script>

<template>
    <div
        v-if="confirmState.open"
        class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-greige-900/50 backdrop-blur-sm"
        @click.self="resolveConfirm(false)"
    >
        <div
            class="bg-white border border-greige-200 rounded-md shadow-xl w-full max-w-md overflow-hidden"
            role="alertdialog"
            aria-modal="true"
        >
            <div class="px-6 py-4 border-b border-greige-200 flex items-center justify-between">
                <h3 class="text-base font-medium text-greige-800">{{ confirmState.title }}</h3>
                <button
                    type="button"
                    @click="resolveConfirm(false)"
                    class="text-greige-400 hover:text-greige-800 text-2xl leading-none"
                    aria-label="Đóng"
                >
                    &times;
                </button>
            </div>

            <div class="p-6">
                <p class="text-sm text-greige-700 leading-relaxed">{{ confirmState.message }}</p>
            </div>

            <div class="px-6 py-4 bg-greige-50 border-t border-greige-200 flex items-center justify-end gap-2">
                <button
                    type="button"
                    @click="resolveConfirm(false)"
                    class="px-4 py-2 text-xs font-medium border border-greige-300 bg-white rounded text-greige-700 hover:bg-greige-100 transition-colors"
                >
                    {{ confirmState.cancelLabel }}
                </button>
                <button
                    type="button"
                    @click="resolveConfirm(true)"
                    class="px-4 py-2 text-xs font-medium uppercase tracking-wider bg-red-700 hover:bg-red-800 text-white rounded transition-colors"
                >
                    {{ confirmState.confirmLabel }}
                </button>
            </div>
        </div>
    </div>
</template>

