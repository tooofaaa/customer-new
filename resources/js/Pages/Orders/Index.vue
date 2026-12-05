<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { Search, Package, Clock, Truck, CheckCircle, XCircle, ArrowUpRight } from 'lucide-vue-next';

const page = usePage();
const orders = computed(() => { const p = page.props.orders; if(!p) return []; return Array.isArray(p) ? p : (p.data ?? []); });

const searchQuery = ref('');
const statusFilter = ref('all');

const statuses = [
    { value: 'all', label: 'All Statuses', class: 'badge-neutral' },
    { value: 'pending', label: 'Pending', class: 'badge-warning' },
    { value: 'confirmed', label: 'Confirmed', class: 'badge-info' },
    { value: 'processing', label: 'Processing', class: 'badge-info' },
    { value: 'shipped', label: 'Shipped', class: 'badge-info' },
    { value: 'delivered', label: 'Delivered', class: 'badge-success' },
    { value: 'cancelled', label: 'Cancelled', class: 'badge-danger' },
];

const formatCurrency = (amount) => {
    return new Intl.NumberFormat('en-SA', { style: 'currency', currency: 'SAR' }).format(amount ?? 0);
};

const statusIcon = (status) => {
    const map = {
        pending: Clock,
        confirmed: Package,
        processing: Truck,
        shipped: Truck,
        delivered: CheckCircle,
        cancelled: XCircle,
    };
    return map[status] ?? Package;
};

const statusLabel = (status) => {
    const map = {
        pending: 'Pending',
        confirmed: 'Confirmed',
        processing: 'Processing',
        shipped: 'Shipped',
        delivered: 'Delivered',
        cancelled: 'Cancelled',
    };
    return map[status] ?? status;
};

const filteredOrders = computed(() => {
    let list = orders.value;
    if (searchQuery.value) {
        const q = searchQuery.value.toLowerCase();
        list = list.filter(o => o.po_code?.toLowerCase().includes(q));
    }
    if (statusFilter.value !== 'all') {
        list = list.filter(o => o.status === statusFilter.value);
    }
    return list;
});
</script>

<template>
    <Head title="My Orders" />

    <AppLayout>
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold text-text-primary">My Orders</h1>
                <p class="text-sm text-text-secondary mt-1">Track and manage your purchase orders.</p>
            </div>
        </div>

        <!-- Filters -->
        <div class="flex gap-2 mb-6">
            <div class="relative flex-1 max-w-md">
                <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-text-tertiary" />
                <input
                    v-model="searchQuery"
                    type="text"
                    placeholder="Search by PO code..."
                    class="input pl-9"
                />
            </div>
            <div class="relative flex-1 max-w-xs">
                <select
                    v-model="statusFilter"
                    class="input appearance-none pr-10"
                >
                    <option v-for="s in statuses" :key="s.value" :value="s.value">{{ s.label }}</option>
                </select>
                <div class="absolute right-3 top-1/2 -translate-y-1/2 text-text-tertiary pointer-events-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </div>
            </div>
        </div>

        <div v-if="filteredOrders.length" class="space-y-3">
            <div v-for="order in filteredOrders" :key="order.po_code" class="card hover:shadow-sm transition-shadow cursor-pointer"
                 @click="router.visit(route('orders.show', order))">
                <div class="flex items-center justify-between pb-3 border-b border-border">
                    <div class="flex items-center gap-2">
                        <component :is="statusIcon(order.status)" class="w-4 h-4 text-text-tertiary" />
                        <span class="text-xs font-semibold text-text-primary uppercase tracking-wide">PO {{ order.po_code }}</span>
                    </div>
                    <span class="text-xs text-text-tertiary">{{ order.created_at }}</span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 pt-3">
                    <div>
                        <p class="text-xs text-text-tertiary uppercase tracking-wide mb-1">Supplier</p>
                        <p class="text-sm text-text-secondary truncate">{{ order.supplier_name ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-text-tertiary uppercase tracking-wide mb-1">Total</p>
                        <p class="text-sm font-medium text-text-primary">{{ formatCurrency(order.total) }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-text-tertiary uppercase tracking-wide mb-1">Items</p>
                        <p class="text-sm text-text-secondary">{{ order.item_count ?? 0 }}</p>
                    </div>
                    <div>
                        <span :class="badgeClass(order.status)" class="badge text-xs">
                            {{ statusLabel(order.status) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div v-else class="text-center py-20">
            <Package class="w-10 h-10 text-text-tertiary mx-auto mb-4" />
            <h2 class="text-base font-semibold text-text-primary mb-1">No orders found</h2>
            <p class="text-sm text-text-secondary mb-6">Try adjusting your search or filters.</p>
            <Link :href="route('products.index')" class="btn-primary px-6 py-2">Start Shopping</Link>
        </div>
    </AppLayout>
</template>

<script>
export default {
    methods: {
        badgeClass(status) {
            const map = {
                pending: 'badge-warning',
                confirmed: 'badge-info',
                processing: 'badge-info',
                shipped: 'badge-info',
                delivered: 'badge-success',
                cancelled: 'badge-danger',
            };
            return map[status] ?? 'badge-neutral';
        },
    },
};
</script>
