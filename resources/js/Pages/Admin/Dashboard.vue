<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';

defineProps({
    stats: Object,
    recentMessages: Array,
});
</script>

<template>
    <Head title="Dashboard" />

    <AdminLayout>
        <template #header>
            <h1 class="text-xl font-medium text-greige-800">Dashboard</h1>
        </template>

        <div class="space-y-8">
            <!-- Stats cards -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <Link href="/admin/messages" class="bg-white p-5 border border-greige-200 hover:border-greige-400 transition-colors">
                    <p class="text-xs uppercase tracking-wider text-greige-500">Tin nhắn chưa đọc</p>
                    <p class="text-2xl font-medium text-greige-800 mt-1">{{ stats.unreadMessages }}</p>
                    <p class="text-xs text-greige-400 mt-1">Form trang Contact · Tổng: {{ stats.totalMessages }}</p>
                </Link>
                <Link href="/admin/pages/home" class="bg-white p-5 border border-greige-200 hover:border-greige-400 transition-colors">
                    <p class="text-xs uppercase tracking-wider text-greige-500">Ảnh Gallery</p>
                    <p class="text-2xl font-medium text-greige-800 mt-1">{{ stats.galleryCount }}</p>
                    <p class="text-xs text-greige-400 mt-1">Mục "The Studio" trang Home</p>
                </Link>
                <Link href="/admin/pages/services" class="bg-white p-5 border border-greige-200 hover:border-greige-400 transition-colors">
                    <p class="text-xs uppercase tracking-wider text-greige-500">Dịch vụ</p>
                    <p class="text-2xl font-medium text-greige-800 mt-1">{{ stats.servicesCount }}</p>
                    <p class="text-xs text-greige-400 mt-1">Bảng dịch vụ trang Services</p>
                </Link>
                <Link href="/admin/media" class="bg-white p-5 border border-greige-200 hover:border-greige-400 transition-colors">
                    <p class="text-xs uppercase tracking-wider text-greige-500">Thư viện Media</p>
                    <p class="text-2xl font-medium text-greige-800 mt-1">{{ stats.mediaCount }}</p>
                    <p class="text-xs text-greige-400 mt-1">Kho ảnh dùng chung (Storage)</p>
                </Link>
            </div>

            <!-- Recent Messages -->
            <div class="bg-white border border-greige-200 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base font-medium text-greige-800">Tin nhắn liên hệ gần đây</h2>
                    <Link href="/admin/messages" class="text-xs font-medium uppercase tracking-wider text-greige-600 hover:underline">
                        Xem tất cả →
                    </Link>
                </div>

                <div v-if="recentMessages.length === 0" class="text-sm text-greige-500 py-4">
                    Chưa có tin nhắn liên hệ nào.
                </div>

                <div v-else class="divide-y divide-greige-200">
                    <div v-for="msg in recentMessages" :key="msg.id" class="py-3 flex items-start justify-between gap-4">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="font-medium text-sm text-greige-800">{{ msg.name }}</span>
                                <span
                                    :class="[
                                        'px-2 py-0.5 text-[10px] uppercase tracking-wider rounded font-medium',
                                        msg.status === 'unread' ? 'bg-amber-100 text-amber-800' : 'bg-greige-100 text-greige-600',
                                    ]"
                                >
                                    {{ msg.status }}
                                </span>
                            </div>
                            <p class="text-xs text-greige-500">{{ msg.email }} <span v-if="msg.phone">· {{ msg.phone }}</span></p>
                            <p class="text-sm text-greige-700 mt-1 line-clamp-1">{{ msg.message }}</p>
                        </div>
                        <span class="text-xs text-greige-400 shrink-0">{{ new Date(msg.created_at).toLocaleDateString() }}</span>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
