<script setup>
import { ref, onMounted } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { Bell } from 'lucide-vue-next';
import { echo } from '@/echo';

const notifications = ref([]);
const unreadCount = ref(0);
const isOpen = ref(false);

const page = usePage();
const userId = page.props.auth?.user?.id;
const userType = page.props.auth?.user?.role_type ?? 'customer';

onMounted(() => {
    // Subscribe to user's notification channels
    echo.channel(`customer:orders:${userId}`).listen('OrderStatusChanged', (e) => {
        notifications.value.unshift({
            type: 'order_status',
            title: 'Order Status Updated',
            body: `Order #${e.poCode} is now ${e.newStatus}`,
            data: e,
            created_at: new Date().toISOString(),
        });
        unreadCount.value = notifications.value.filter((n) => !n.read).length;
    });

    echo.channel(`supplier:orders:${userId}`).listen('OrderCreated', (e) => {
        notifications.value.unshift({
            type: 'order_created',
            title: 'New Order Received',
            body: `Order #${e.poCode} from ${e.customerName}`,
            data: e,
            created_at: new Date().toISOString(),
        });
        unreadCount.value = notifications.value.filter((n) => !n.read).length;
    });

    echo.channel(`supplier:wallet:${userId}`).listen('WalletTransactionCreated', (e) => {
        notifications.value.unshift({
            type: 'wallet_transaction',
            title: 'Wallet Transaction',
            body: `₿${e.amount} ${e.type === 'debit' ? 'debited' : 'credited'} to your wallet`,
            data: e,
            created_at: new Date().toISOString(),
        });
        unreadCount.value = notifications.value.filter((n) => !n.read).length;
    });
});

const toggleDropdown = () => {
    isOpen.value = !isOpen.value;
};

const markAsRead = (notification) => {
    notification.read = true;
};

const markAllAsRead = () => {
    notifications.value.forEach((n) => {
        n.read = true;
    });
    unreadCount.value = 0;
};
</script>

<template>
    <div class="relative">
        <!-- Bell button -->
        <button @click="toggleDropdown" class="relative btn-ghost p-2 rounded-lg">
            <Bell class="w-5 h-5" />
            <span v-if="unreadCount > 0" class="absolute top-1 right-1 w-2 h-2 bg-status-danger rounded-full"></span>
        </button>

        <!-- Dropdown -->
        <div
            v-if="isOpen"
            class="absolute right-0 mt-2 w-80 bg-surface-raised border border-border rounded-lg shadow-lg z-50"
        >
            <div class="p-4 border-b border-border flex items-center justify-between">
                <h3 class="text-sm font-semibold text-text-primary">Notifications</h3>
                <button
                    @click="markAllAsRead"
                    class="text-xs text-brand hover:text-brand-dark"
                >
                    Mark all as read
                </button>
            </div>

            <div v-if="notifications.length === 0" class="p-4 text-center text-text-tertiary text-sm">
                No new notifications
            </div>

            <div v-else class="max-h-60 overflow-y-auto">
                <div
                    v-for="notification in notifications"
                    :key="notification.created_at + notification.type"
                    class="p-3 border-b border-border hover:bg-surface-overlay cursor-pointer"
                    @click="markAsRead(notification)"
                >
                    <div class="flex items-start justify-between">
                        <span class="text-sm font-medium text-text-primary">
                            {{ notification.title }}
                        </span>
                        <span class="text-xs text-text-tertiary">
                            {{ new Date(notification.created_at).toLocaleTimeString() }}
                        </span>
                    </div>
                    <p class="text-xs text-text-secondary mt-1">{{ notification.body }}</p>
                </div>
            </div>

            <div v-if="notifications.some((n) => !n.read)" class="border-t border-border p-3 text-center">
                <button
                    @click="markAllAsRead"
                    class="text-xs text-brand hover:text-brand-dark"
                >
                    Mark all as read
                </button>
            </div>
        </div>
    </div>
</template>
