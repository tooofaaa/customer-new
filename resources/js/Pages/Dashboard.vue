<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import {
    ShoppingCart, Package, Wallet, Star, TrendingUp, Clock, ArrowUpRight, ShieldCheck, AlertCircle, Info
} from 'lucide-vue-next';

const page = usePage();
const props = defineProps({
    supplier: Object,
    stats: Object,
    verificationStatus: String,
    recentOrders: Array,
});

const user = computed(() => page.props.auth?.user ?? {});

const formatCurrency = (amount) => {
    return new Intl.NumberFormat('en-SA', { style: 'currency', currency: 'SAR' }).format(amount ?? 0);
};

const statsList = computed(() => [
    {
        label: 'Membership Tier',
        value: (props.stats?.membership_tier ?? 'Standard').charAt(0).toUpperCase() + (props.stats?.membership_tier ?? 'Standard').slice(1),
        delta: props.stats?.membership_delta ?? '0 pts to next tier',
        icon: Star,
        color: 'text-status-warning',
        bg: 'bg-status-warning/10',
    },
    {
        label: 'Lifetime Spend',
        value: formatCurrency(props.stats?.lifetime_spend ?? 0),
        delta: props.stats?.lifetime_delta ?? 'This year',
        icon: ShoppingCart,
        color: 'text-brand',
        bg: 'bg-brand-soft',
    },
    {
        label: 'Recent Orders',
        value: props.stats?.recent_orders_count ?? 0,
        delta: props.stats?.orders_delta ?? 'Last 30 days',
        icon: Package,
        color: 'text-status-info',
        bg: 'bg-status-info/10',
    },
    {
        label: 'Wallet Balance',
        value: formatCurrency(props.stats?.wallet_balance ?? 0),
        delta: props.stats?.wallet_delta ?? 'Available',
        icon: Wallet,
        color: 'text-status-success',
        bg: 'bg-status-success/10',
    },
    {
        label: 'Active Bookings',
        value: props.stats?.active_bookings ?? 0,
        delta: props.stats?.bookings_delta ?? 'This month',
        icon: Clock,
        color: 'text-status-info',
        bg: 'bg-status-info/10',
    },
]);

const showBanner = computed(() => props.verificationStatus && props.verificationStatus !== 'approved');
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout>
        <!-- Verification status banner -->
        <div v-if="showBanner" class="mb-6 card border-status-warning/20 bg-status-warning/10">
            <div class="flex items-start gap-3">
                <AlertCircle class="w-5 h-5 text-status-warning shrink-0 mt-0.5" />
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-text-primary mb-1">
                        Account verification {{ props.verificationStatus === 'pending' ? 'pending' : 'required' }}
                    </p>
                    <p class="text-xs text-text-secondary mb-3">
                        Complete onboarding to unlock wholesale pricing, wallet top-ups, and priority support.
                    </p>
                    <Link :href="route('onboarding.wizard')" class="btn-primary text-xs px-3 py-1.5">
                        Complete onboarding
                    </Link>
                </div>
            </div>
        </div>

        <!-- Page header -->
        <div class="mb-6">
            <h1 class="text-xl font-bold text-text-primary">
                Good day, {{ user.name?.split(' ')[0] ?? 'Customer' }} 👋
            </h1>
            <p class="text-sm text-text-secondary mt-1">
                Here's an overview of your account activity.
            </p>
        </div>

        <!-- Stat cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4 mb-6">
            <div v-for="stat in statsList" :key="stat.label" class="stat-card">
                <div class="flex items-center justify-between mb-3">
                    <span class="stat-label">{{ stat.label }}</span>
                    <div :class="['w-8 h-8 rounded-lg flex items-center justify-center', stat.bg]">
                        <component :is="stat.icon" :class="['w-4 h-4', stat.color]" />
                    </div>
                </div>
                <div class="stat-value">{{ stat.value }}</div>
                <div class="stat-delta mt-1">{{ stat.delta }}</div>
            </div>
        </div>

        <!-- Quick actions -->
        <div class="card mb-6">
            <div class="section-header">
                <h2 class="section-title">Quick Actions</h2>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                <Link
                    v-for="action in [
                        { label: 'Shop Products', icon: Package, href: route('products.index') },
                        { label: 'View Orders', icon: ShoppingCart, href: route('orders.index') },
                        { label: 'View Wallet', icon: Wallet, href: route('wallet.index') },
                    ]"
                    :key="action.label"
                    :href="action.href"
                    class="flex flex-col items-center gap-2 p-4 rounded-xl bg-surface-overlay hover:bg-surface-sunken transition-colors cursor-pointer border border-border"
                >
                    <component :is="action.icon" class="w-5 h-5 text-text-secondary" />
                    <span class="text-xs font-medium text-text-secondary">{{ action.label }}</span>
                </Link>
            </div>
        </div>

        <!-- Two columns: Recent orders + Verification -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            <!-- Recent Orders -->
            <div class="card">
                <div class="section-header">
                    <h2 class="section-title">Recent Orders</h2>
                    <Link :href="route('orders.index')" class="btn-ghost text-xs px-2 py-1 rounded-md flex items-center gap-1">
                        View all <ArrowUpRight class="w-3 h-3" />
                    </Link>
                </div>
                <div v-if="recentOrders && recentOrders.length" class="table-wrapper">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="w-1/3">PO Code</th>
                                <th class="w-1/4">Supplier</th>
                                <th class="text-right w-1/5">Total</th>
                                <th class="w-1/4">Status</th>
                                <th class="w-1/6">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="order in recentOrders" :key="order.po_code">
                                <td class="font-medium text-text-primary">{{ order.po_code }}</td>
                                <td class="text-text-secondary">{{ order.supplier_name ?? '—' }}</td>
                                <td class="text-right font-medium text-text-primary">{{ formatCurrency(order.total) }}</td>
                                <td>
                                    <span :class="badgeClass(order.status)" class="badge">
                                        {{ order.status.charAt(0).toUpperCase() + order.status.slice(1) }}
                                    </span>
                                </td>
                                <td class="text-text-tertiary">{{ order.created_at ?? '—' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div v-else class="flex flex-col items-center justify-center py-10 text-center">
                    <ShoppingCart class="w-8 h-8 text-text-tertiary mb-2" />
                    <p class="text-sm font-medium text-text-secondary">No recent orders</p>
                    <p class="text-xs text-text-tertiary mt-1">Browse the catalog and place your first order.</p>
                </div>
            </div>

            <!-- Verification info -->
            <div class="card">
                <div class="section-header">
                    <h2 class="section-title">Account Status</h2>
                </div>
                <div class="flex items-start gap-3">
                    <ShieldCheck class="w-5 h-5 text-status-success shrink-0 mt-0.5" />
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-text-primary mb-1">
                            {{ props.verificationStatus === 'approved' ? 'Verified Business' : 'Verification Status' }}
                        </p>
                        <p class="text-xs text-text-secondary">
                            {{ props.verificationStatus === 'approved'
                                ? 'Your account is verified and has access to all portal features.'
                                : 'Your account verification is ' + props.verificationStatus + '. Complete onboarding to get approved.' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script>
export default {
    methods: {
        badgeClass(status) {
            const map = {
                pending: 'badge-warning',
                approved: 'badge-success',
                rejected: 'badge-danger',
                cancelled: 'badge-danger',
                completed: 'badge-success',
                processing: 'badge-info',
            };
            return map[status] ?? 'badge-neutral';
        },
    },
};
</script>
