<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import {
    Package, Truck, Clock, CheckCircle, MapPin, Save, ArrowLeft, FileText
} from 'lucide-vue-next';

const page = usePage();
const order = computed(() => page.props.order ?? {});

const formatCurrency = (amount) => {
    return new Intl.NumberFormat('en-SA', { style: 'currency', currency: 'SAR' }).format(amount ?? 0);
};

const statusSteps = [
    { label: 'Placed', key: 'pending', icon: Package },
    { label: 'Confirmed', key: 'confirmed', icon: CheckCircle },
    { label: 'Processing', key: 'processing', icon: Clock },
    { label: 'Shipped', key: 'shipped', icon: Truck },
    { label: 'Delivered', key: 'delivered', icon: CheckCircle },
];

const currentStatus = computed(() => order.value.status ?? 'pending');
const statusLabel = computed(() => {
    const map = {
        pending: 'Pending',
        confirmed: 'Confirmed',
        processing: 'Processing',
        shipped: 'Shipped',
        delivered: 'Delivered',
        cancelled: 'Cancelled',
    };
    return map[currentStatus.value] ?? currentStatus.value;
});

const statusColor = computed(() => {
    const map = {
        pending: 'text-status-warning',
        confirmed: 'text-status-info',
        processing: 'text-status-info',
        shipped: 'text-status-info',
        delivered: 'text-status-success',
        cancelled: 'text-status-danger',
    };
    return map[currentStatus.value] ?? 'text-text-secondary';
});
</script>

<template>
    <Head title="Order #{{ order.po_code }}" />

    <AppLayout>
        <nav class="mb-6 flex items-center gap-1 text-xs">
            <button @click="router.back()" class="flex items-center gap-2 text-text-tertiary hover:text-text-primary">
                <ArrowLeft class="w-3 h-3" />
                Back to Orders
            </button>
            <span class="text-text-tertiary">/</span>
            <span class="text-text-secondary font-medium">Order {{ order.po_code }}</span>
        </nav>

        <div class="mb-6">
            <h1 class="text-xl font-bold text-text-primary">Order Details</h1>
            <div class="flex items-center gap-3 mt-2">
                <div class="w-2 h-2 rounded-full" :class="{ 'bg-status-success': order.status === 'delivered', 'bg-status-warning': order.status !== 'delivered' && order.status !== 'cancelled', 'bg-status-danger': order.status === 'cancelled' }" />
                <span :class="statusColor" class="text-xs font-medium uppercase tracking-wide">{{ statusLabel }}</span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Left: Timeline + Items -->
            <div class="lg:col-span-8 space-y-6">
                <!-- Timeline -->
                <div class="card">
                    <div class="section-header mb-4">
                        <h2 class="section-title">Order Timeline</h2>
                    </div>
                    <div class="relative pl-6">
                        <div class="absolute left-0 top-0 bottom-0 w-0.5 bg-border" />
                        <div v-for="(step, i) in statusSteps" :key="step.key" class="relative mb-8 last:mb-0">
                            <div class="absolute left-0 -ml-px w-2 h-2 rounded-full"
                                 :class="{
                                     'bg-brand-solid': currentStatusValue(step.key),
                                     'bg-surface-overlay': !currentStatusValue(step.key),
                                 }" />
                            <div class="ml-1">
                                <div class="flex items-center gap-2 mb-1">
                                    <component :is="step.icon" class="w-4 h-4"
                                               :class="{
                                                   'text-brand': currentStatusValue(step.key),
                                                   'text-text-tertiary': !currentStatusValue(step.key),
                                               }" />
                                    <span :class="[currentStatusValue(step.key) ? 'text-text-primary font-medium' : 'text-text-secondary', 'text-sm']">
                                        {{ step.label }}
                                    </span>
                                </div>
                                <p class="text-xs text-text-tertiary">{{ stepDate(i) }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Line items -->
                <div class="card">
                    <div class="section-header mb-3">
                        <h2 class="section-title">Items</h2>
                    </div>
                    <div class="table-wrapper mb-4">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th class="w-1/3">Product</th>
                                    <th class="text-center w-1/6">Qty</th>
                                    <th class="text-right w-1/5">Unit Price</th>
                                    <th class="text-right w-1/4">Total</th>
                                    <th class="w-1/6">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="item in order.items" :key="item.id">
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <img :src="item.image_url || '/images/placeholder.png'" :alt="item.name" class="w-10 h-10 rounded-lg object-cover" />
                                            <div>
                                                <p class="text-sm font-medium text-text-primary">{{ item.name }}</p>
                                                <p class="text-xs text-text-secondary">{{ item.variant_name ?? '' }} · SKU: {{ item.sku }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center text-sm text-text-primary">{{ item.quantity }}</td>
                                    <td class="text-right text-sm text-text-primary">{{ formatCurrency(item.unit_price) }}</td>
                                    <td class="text-right text-sm font-medium text-text-primary">{{ formatCurrency((item.unit_price ?? 0) * (item.quantity ?? 1)) }}</td>
                                    <td>
                                        <span class="badge badge-info text-xs">{{ item.item_status ?? 'Fulfilled' }}</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Right: Summary -->
            <div class="lg:col-span-4 space-y-6">
                <div class="card sticky top-6">
                    <div class="section-header mb-4">
                        <h2 class="section-title">Order Summary</h2>
                    </div>
                    <div class="space-y-3 mb-5">
                        <div class="flex justify-between text-sm">
                            <span class="text-text-secondary">Subtotal</span>
                            <span class="text-text-primary">{{ formatCurrency(order.subtotal ?? 0) }}</span>
                        </div>
                        <div v-if="order.membership_discount > 0" class="flex justify-between text-sm">
                            <span class="text-text-secondary">Membership Discount</span>
                            <span class="text-status-success font-medium">- {{ formatCurrency(order.membership_discount) }}</span>
                        </div>
                        <div v-if="order.coupon_discount > 0" class="flex justify-between text-sm">
                            <span class="text-text-secondary">Coupon Discount</span>
                            <span class="text-status-success font-medium">- {{ formatCurrency(order.coupon_discount) }}</span>
                        </div>
                        <div class="flex justify-between text-sm border-t border-border pt-2">
                            <span class="text-text-secondary">VAT (15%)</span>
                            <span class="text-text-primary">{{ formatCurrency(order.vat_amount ?? 0) }}</span>
                        </div>
                        <div class="flex justify-between text-sm font-bold">
                            <span class="text-text-primary">Total</span>
                            <span class="text-text-primary">{{ formatCurrency(order.total ?? 0) }}</span>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-border space-y-3">
                        <div class="flex items-start gap-3">
                            <MapPin class="w-4 h-4 text-text-tertiary shrink-0 mt-0.5" />
                            <div>
                                <p class="text-xs font-semibold text-text-secondary uppercase tracking-wide mb-1">Shipping Address</p>
                                <p class="text-sm text-text-secondary whitespace-pre-wrap">{{ order.shipping_address }}</p>
                                <p class="text-sm text-text-secondary">{{ order.shipping_city }}, {{ order.shipping_postal_code }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <Truck class="w-4 h-4 text-text-tertiary shrink-0 mt-0.5" />
                            <div>
                                <p class="text-xs font-semibold text-text-secondary uppercase tracking-wide mb-1">Shipping Method</p>
                                <p class="text-sm text-text-secondary">{{ order.shipping_method ?? 'Standard Delivery' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-border">
                        <Link :href="route('orders.invoice', order.id)" class="w-full flex items-center justify-center gap-2 px-4 py-2 btn-secondary text-sm">
                            <Save class="w-4 h-4" />
                            Download Invoice PDF
                        </Link>
                    </div>
                </div>

                <!-- Tracking -->
                <div v-if="order.tracking_number" class="card">
                    <div class="section-header mb-3">
                        <h2 class="section-title">Track Shipment</h2>
                    </div>
                    <div class="flex items-center gap-3 p-3 rounded-lg bg-surface-overlay border border-border">
                        <Package class="w-5 h-5 text-text-tertiary" />
                        <div class="flex-1">
                            <p class="text-xs font-semibold text-text-secondary uppercase tracking-wide">Tracking Number</p>
                            <p class="text-sm text-text-primary font-mono">{{ order.tracking_number }}</p>
                        </div>
                        <Link :href="order.tracking_url" target="_blank" class="btn-primary px-4 py-2 text-xs flex items-center gap-1">
                            Track Order <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script>
export default {
    methods: {
        currentStatusValue(key) {
            const order = this.order;
            const status = order?.status ?? 'pending';
            const orderMap = {
                pending: 0,
                confirmed: 1,
                processing: 2,
                shipped: 3,
                delivered: 4,
            };
            const stepMap = {
                pending: 0,
                confirmed: 1,
                processing: 2,
                shipped: 3,
                delivered: 4,
            };
            return (orderMap[status] ?? 0) >= (stepMap[key] ?? 0);
        },
        stepDate(i) {
            const dates = ['Just now', 'Today', 'Today', 'In transit', 'Delivered'];
            return dates[i] ?? '';
        },
    },
    computed: {
        order() {
            return this.order;
        },
    },
};
</script>
