<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { Bell, Clock, Mail, ArrowLeft, ChevronRight } from 'lucide-vue-next';

const page = usePage();
// The controller paginates the list, so the rows live under `data`.
const notifications = computed(() => page.props.notifications?.data ?? []);
const unreadCount = computed(() => page.props.unread_count ?? 0);

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('en-SA', { month: 'short', day: 'numeric' });
};

const markAsRead = (id) => {
    // Could be an inline patch, but handled server-side
};

const typeIcon = (type) => {
    const map = {
        order: ChevronRight,
        promotion: Mail,
        system: Bell,
        warning: Clock,
    };
    return map[type] ?? Bell;
};
</script>

<template>
    <Head title="Notifications" />

    <AppLayout>
        <nav class="mb-6 flex items-center gap-1 text-xs">
            <button @click="history.back()" class="flex items-center gap-2 text-text-tertiary hover:text-text-primary">
                <ArrowLeft class="w-3 h-3" />
                Back
            </button>
            <span class="text-text-tertiary">/</span>
            <span class="text-text-secondary font-medium">Notifications</span>
        </nav>

        <div class="mb-6">
            <h1 class="text-xl font-bold text-text-primary">Notifications</h1>
            <p class="text-sm text-text-secondary mt-1">Stay updated on your orders and account activity.</p>
        </div>

        <!-- Unread count badge -->
        <div v-if="unreadCount > 0" class="mb-4 inline-flex items-center gap-2 px-3 py-1 rounded-full bg-status-info text-status-info text-xs font-medium border border-status-info/30">
            <Bell class="w-3 h-3" />
            <span>{{ unreadCount }} unread</span>
        </div>

        <div v-if="notifications.length" class="space-y-3">
            <div v-for="notification in notifications" :key="notification.id"
                 class="card p-4 cursor-pointer hover:bg-surface-overlay transition-colors group"
                 :class="{ 'border-brand/50': !notification.is_read }">
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-surface-overlay flex items-center justify-center shrink-0">
                        <component :is="typeIcon(notification.type)" class="w-4 h-4 text-text-secondary" />
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex justify-between mb-1">
                            <h3 class="text-sm font-medium text-text-primary">{{ notification.title }}</h3>
                            <span class="text-[10px] text-text-tertiary">{{ formatDate(notification.created_at) }}</span>
                        </div>
                        <p class="text-sm text-text-secondary line-clamp-2">{{ notification.body }}</p>
                        <div v-if="!notification.is_read" class="mt-2 flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-status-info" />
                            <span class="text-xs text-status-info font-medium">Unread</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div v-else class="text-center py-20">
            <Bell class="w-10 h-10 text-text-tertiary mx-auto mb-4" />
            <h2 class="text-base font-semibold text-text-primary mb-1">No notifications</h2>
            <p class="text-sm text-text-secondary">You're all caught up.</p>
        </div>
    </AppLayout>
</template>
