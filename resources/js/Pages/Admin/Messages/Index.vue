<script setup>
import { ref, watch } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { useConfirm } from '@/composables/useConfirm';

const { askConfirm } = useConfirm();

const props = defineProps({
    messages: Object,
    filterStatus: String,
    search: { type: String, default: '' },
    counts: Object,
});

const searchQuery = ref(props.search || '');
const selectedMessage = ref(null);
const noteForm = useForm({
    status: 'unread',
    admin_notes: '',
});

watch(
    () => props.search,
    (val) => {
        searchQuery.value = val || '';
    }
);

const applySearch = () => {
    router.get(
        '/admin/messages',
        {
            status: props.filterStatus || 'all',
            search: searchQuery.value.trim() || undefined,
        },
        {
            preserveState: true,
            preserveScroll: true,
        }
    );
};

const clearSearch = () => {
    searchQuery.value = '';
    router.get(
        '/admin/messages',
        { status: props.filterStatus || 'all' },
        {
            preserveState: true,
            preserveScroll: true,
        }
    );
};

const buildTabHref = (statusKey) => {
    const params = new URLSearchParams();
    params.set('status', statusKey);
    if (searchQuery.value.trim()) {
        params.set('search', searchQuery.value.trim());
    }
    return `/admin/messages?${params.toString()}`;
};

const formatPageLabel = (label) => {
    if (label.includes('Previous')) return '‹ Trước';
    if (label.includes('Next')) return 'Sau ›';
    return label;
};

const openMessage = (msg) => {
    selectedMessage.value = msg;
    noteForm.status = msg.status === 'replied' ? 'replied' : 'unread';
    noteForm.admin_notes = msg.admin_notes || '';
};

const updateMessage = () => {
    if (!selectedMessage.value) return;
    noteForm.patch(`/admin/messages/${selectedMessage.value.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            selectedMessage.value.status = noteForm.status;
            selectedMessage.value.admin_notes = noteForm.admin_notes;
        },
    });
};

const deleteMessage = async (id) => {
    const confirmed = await askConfirm('Xóa tin nhắn này vĩnh viễn?');
    if (!confirmed) return;
    router.delete(`/admin/messages/${id}`, {
        preserveScroll: true,
        onSuccess: () => {
            if (selectedMessage.value?.id === id) selectedMessage.value = null;
        },
    });
};

const statusTabs = [
    { key: 'all', label: 'Tất cả' },
    { key: 'unread', label: 'Chưa đọc' },
    { key: 'replied', label: 'Đã phản hồi' },
];
</script>

<template>
    <Head title="Hộp thư Liên hệ" />

    <AdminLayout>
        <template #header>
            <h1 class="text-xl font-medium text-greige-800">Hộp thư Liên hệ</h1>
        </template>

        <div class="space-y-6">
            <!-- Search & Status Filters -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex flex-wrap gap-2">
                    <Link
                        v-for="tab in statusTabs"
                        :key="tab.key"
                        :href="buildTabHref(tab.key)"
                        :class="[
                            'px-3.5 py-1.5 text-xs font-medium uppercase tracking-wider rounded border transition-colors',
                            filterStatus === tab.key
                                ? 'bg-greige-600 text-white border-greige-600'
                                : 'bg-white text-greige-700 border-greige-200 hover:bg-greige-100',
                        ]"
                    >
                        {{ tab.label }} ({{ counts[tab.key] || 0 }})
                    </Link>
                </div>

                <form @submit.prevent="applySearch" class="flex items-center gap-2 w-full md:w-auto">
                    <input
                        v-model="searchQuery"
                        type="search"
                        placeholder="Tìm tên, email, SĐT, nội dung..."
                        class="w-full md:w-72 px-3 py-1.5 text-sm bg-white border border-greige-300 rounded focus:outline-none focus:border-greige-600"
                    />
                    <button
                        type="submit"
                        class="px-4 py-1.5 bg-greige-600 hover:bg-greige-700 text-white text-xs font-medium uppercase tracking-wider rounded shrink-0"
                    >
                        Tìm
                    </button>
                    <button
                        v-if="search"
                        type="button"
                        @click="clearSearch"
                        class="px-3 py-1.5 bg-white border border-greige-300 hover:bg-greige-100 text-xs text-greige-700 rounded shrink-0"
                    >
                        Xóa
                    </button>
                </form>
            </div>

            <div class="grid lg:grid-cols-12 gap-6">
                <!-- List + Pagination -->
                <div class="lg:col-span-7 space-y-4">
                    <div class="bg-white border border-greige-200 divide-y divide-greige-200">
                        <div v-if="messages.data.length === 0" class="p-8 text-center text-sm text-greige-500">
                            Không có tin nhắn nào phù hợp.
                        </div>

                        <div
                            v-for="msg in messages.data"
                            :key="msg.id"
                            @click="openMessage(msg)"
                            :class="[
                                'p-4 cursor-pointer transition-colors hover:bg-greige-50',
                                selectedMessage?.id === msg.id ? 'bg-greige-100/70' : '',
                                msg.status === 'unread' ? 'border-l-4 border-l-greige-600' : '',
                            ]"
                        >
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <span class="font-medium text-sm text-greige-800">{{ msg.name }}</span>
                                    <span
                                        :class="[
                                            'ml-2 px-2 py-0.5 text-[10px] uppercase tracking-wider rounded font-medium',
                                            msg.status === 'unread' ? 'bg-amber-100 text-amber-800' :
                                            msg.status === 'replied' ? 'bg-emerald-100 text-emerald-800' : 'bg-greige-100 text-greige-600',
                                        ]"
                                    >
                                        {{ msg.status }}
                                    </span>
                                </div>
                                <span class="text-xs text-greige-400 shrink-0">{{ new Date(msg.created_at).toLocaleString() }}</span>
                            </div>
                            <p class="text-xs text-greige-500 mt-0.5">{{ msg.email }} <span v-if="msg.phone">· {{ msg.phone }}</span></p>
                            <p class="text-sm text-greige-700 mt-2 line-clamp-2">{{ msg.message }}</p>
                        </div>
                    </div>

                    <!-- Pagination Controls -->
                    <nav v-if="messages.last_page > 1" class="flex flex-wrap items-center gap-1 text-xs text-greige-600" aria-label="Phân trang tin nhắn">
                        <template v-for="(link, idx) in messages.links" :key="idx">
                            <span
                                v-if="!link.url"
                                class="px-3 py-1.5 border border-greige-200 bg-greige-50 text-greige-400 rounded cursor-not-allowed"
                            >
                                {{ formatPageLabel(link.label) }}
                            </span>
                            <Link
                                v-else
                                :href="link.url"
                                preserve-scroll
                                :class="[
                                    'px-3 py-1.5 border rounded transition-colors',
                                    link.active
                                        ? 'bg-greige-600 text-white border-greige-600 font-medium'
                                        : 'bg-white text-greige-700 border-greige-200 hover:bg-greige-100',
                                ]"
                            >
                                {{ formatPageLabel(link.label) }}
                            </Link>
                        </template>
                    </nav>
                </div>

                <!-- Detail Panel -->
                <div class="lg:col-span-5 bg-white border border-greige-200 p-6 h-fit sticky top-20">
                    <div v-if="!selectedMessage" class="text-sm text-greige-500 text-center py-10">
                        Chọn một tin nhắn bên trái để xem chi tiết & cập nhật trạng thái.
                    </div>

                    <div v-else class="space-y-4">
                        <div class="flex items-start justify-between border-b border-greige-200 pb-3">
                            <div>
                                <h2 class="text-lg font-medium text-greige-800">{{ selectedMessage.name }}</h2>
                                <p class="text-xs text-greige-500">{{ selectedMessage.email }}</p>
                                <p v-if="selectedMessage.phone" class="text-xs text-greige-500">{{ selectedMessage.phone }}</p>
                            </div>
                            <button type="button" @click="deleteMessage(selectedMessage.id)" class="text-xs text-red-600 hover:underline">
                                Xóa
                            </button>
                        </div>

                        <div class="bg-greige-50 p-4 border border-greige-200 text-sm text-greige-800 whitespace-pre-line">
                            {{ selectedMessage.message }}
                        </div>

                        <form @submit.prevent="updateMessage" class="space-y-3 pt-2">
                            <div>
                                <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Trạng thái</label>
                                <select v-model="noteForm.status" class="w-full px-3 py-2 text-sm border border-greige-300">
                                    <option value="unread">Chưa đọc (Unread)</option>
                                    <option value="replied">Đã phản hồi (Replied)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium uppercase tracking-wider text-greige-700 mb-1">Ghi chú nội bộ</label>
                                <textarea v-model="noteForm.admin_notes" rows="3" placeholder="Ghi chú lịch hẹn hoặc phản hồi..." class="w-full px-3 py-2 text-sm border border-greige-300" />
                            </div>
                            <button type="submit" :disabled="noteForm.processing" class="w-full py-2 bg-greige-600 hover:bg-greige-700 text-white text-xs font-medium uppercase tracking-wider disabled:opacity-50">
                                {{ noteForm.processing ? 'Đang lưu...' : 'Lưu' }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
