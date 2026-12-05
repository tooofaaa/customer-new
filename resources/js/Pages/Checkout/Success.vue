<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { Package, Truck, ShieldCheck, Clock, Mail } from 'lucide-vue-next';

const page = usePage();
const order = computed(() => page.props.order ?? {});

const formatCurrency = (amount) => {
    return new Intl.NumberFormat('en-SA', { style: 'currency', currency: 'SAR' }).format(amount ?? 0);
};

const statusLabel = computed(() => {
    const map = {
        pending: 'Pending',
        confirmed: 'Confirmed',
        processing: 'Processing',
        shipped: 'Shipped',
        delivered: 'Delivered',
        cancelled: 'Cancelled',
    };
    return map[order.value.status] ?? order.value.status;
});

const statusClass = computed(() => {
    const map = {
        pending: 'badge-warning',
        confirmed: 'badge-info',
        processing: 'badge-info',
        shipped: 'badge-info',
        delivered: 'badge-success',
        cancelled: 'badge-danger',
    };
    return map[order.value.status] ?? 'badge-neutral';
});
</script>

<template>
    <Head title="Order Confirmation" />

    <AppLayout>
        <div class="mb-8 text-center">
            <ShieldCheck class="w-16 h-16 text-status-success mx-auto mb-6" />
            <h1 class="text-2xl font-bold text-text-primary mb-2">Order Confirmed</h1>
            <p class="text-sm text-text-secondary mb-6">
                Thank you for your purchase. Your order has been placed successfully.
            </p>
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-border bg-surface-overlay">
                <span class="text-xs font-semibold text-text-primary uppercase tracking-wide">PO Code:</span>
                <span class="text-xs font-mono text-text-primary">{{ order.po_code }}</span>
            </div>
        </div>

        <!-- Order summary -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2">
                <div class="card">
                    <div class="section-header mb-4">
                        <h2 class="section-title">Order Summary</h2>
                    </div>
                    <div class="space-y-3 mb-5">
                        <div class="flex justify-between text-sm border-b border-border pb-2">
                            <span class="text-text-secondary">Subtotal</span>
                            <span class="text-text-primary">{{ formatCurrency(order.subtotal ?? 0) }}</span>
                        </div>
                        <div v-if="order.membership_discount > 0" class="flex justify-between text-sm border-b border-border pb-2">
                            <span class="text-text-secondary">Membership Discount</span>
                            <span class="text-status-success font-medium">- {{ formatCurrency(order.membership_discount) }}</span>
                        </div>
                        <div v-if="order.coupon_discount > 0" class="flex justify-between text-sm border-b border-border pb-2">
                            <span class="text-text-secondary">Coupon Discount</span>
                            <span class="text-status-success font-medium">- {{ formatCurrency(order.coupon_discount) }}</span>
                        </div>
                        <div class="flex justify-between text-sm border-b border-border pb-2">
                            <span class="text-text-secondary">VAT (15%)</span>
                            <span class="text-text-primary">{{ formatCurrency(order.value.vat_amount ?? 0) }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-text-secondary">Total</span>
                            <span class="font-bold text-text-primary">{{ formatCurrency(order.value.total ?? 0) }}</span>
                        </div>
                    </div>

                    <div class="overflow-y-auto max-h-[300px]">
                        <div v-for="item in order.items" :key="item.id" class="flex gap-3 py-3 border-b border-border last:border-0">
                            <div class="w-12 h-12 flex-shrink-0 overflow-hidden rounded-lg bg-surface-overlay">
                                <img :src="item.image_url || '/images/placeholder.png'" :alt="item.name" class="w-full h-full object-cover" />
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-text-primary line-clamp-1">{{ item.name }}</p>
                                <p class="text-xs text-text-tertiary">{{ item.variant_name ?? '' }} · Qty {{ item.quantity }}</p>
                            </div>
                            <span class="text-sm font-medium text-text-primary text-right">{{ formatCurrency((item.unit_price ?? 0) * (item.quantity ?? 1)) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-1">
                <div class="card sticky top-6">
                    <div class="section-header mb-4">
                        <h2 class="section-title">Order Details</h2>
                    </div>
                    <div class="space-y-4">
                        <div class="flex items-start gap-3">
                            <Package class="w-4 h-4 text-text-tertiary shrink-0 mt-0.5" />
                            <div>
                                <p class="text-xs font-semibold text-text-secondary uppercase tracking-wide">Order Number</p>
                                <p class="text-sm text-text-primary font-mono">{{ order.po_code }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <Clock class="w-4 h-4 text-text-tertiary shrink-0 mt-0.5" />
                            <div>
                                <p class="text-xs font-semibold text-text-secondary uppercase tracking-wide">Placed On</p>
                                <p class="text-sm text-text-primary">{{ order.value.created_at }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-4 h-4 rounded-full status-dot" :class="{
                                'bg-status-success': order.value.status === 'delivered',
                                'bg-status-warning': order.value.status === 'pending' || order.value.status === 'confirmed' || order.value.status === 'processing',
                                'bg-status-info': order.value.status === 'shipped',
                                'bg-status-danger': order.value.status === 'cancelled',
                            }" />
                            <div>
                                <p class="text-xs font-semibold text-text-secondary uppercase tracking-wide">Status</p>
                                <span :class="statusClass" class="badge text-xs">{{ statusLabel }}</span>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <Truck class="w-4 h-4 text-text-tertiary shrink-0 mt-0.5" />
                            <div>
                                <p class="text-xs font-semibold text-text-secondary uppercase tracking-wide">Shipping Method</p>
                                <p class="text-sm text-text-primary">{{ order.value.shipping_method ?? 'Standard Delivery' }}</p>
                            </div>
                        </div>
                        <div class="pt-4 border-t border-border">
                            <p class="text-xs font-semibold text-text-secondary uppercase tracking-wide mb-2">Shipping Address</p>
                            <p class="text-sm text-text-secondary whitespace-pre-wrap">{{ order.value.shipping_address }}</p>
                            <p class="text-sm text-text-secondary">{{ order.value.shipping_city }}, {{ order.value.shipping_postal_code }}</p>
                        </div>
                    </div>
                </div>

                <!-- Tracking -->
                <div v-if="order.value.tracking_number" class="card mt-6">
                    <div class="section-header mb-3">
                        <h2 class="section-title">Track Your Order</h2>
                    </div>
                    <div class="flex items-center gap-3 p-3 rounded-lg bg-surface-overlay border border-border">
                        <Package class="w-5 h-5 text-text-tertiary" />
                        <div class="flex-1">
                            <p class="text-xs font-semibold text-text-secondary uppercase tracking-wide">Tracking Number</p>
                            <p class="text-sm text-text-primary font-mono">{{ order.value.tracking_number }}</p>
                        </div>
                        <Link :href="order.value.tracking_url" target="_blank" class="btn-primary px-4 py-2 text-xs flex items-center gap-1">
                            Track <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </Link>
                    </div>
                </div>

                <!-- Invoice -->
                <div class="card mt-6">
                    <div class="section-header mb-3">
                        <h2 class="section-title">Invoice</h2>
                    </div>
                    <button
                        @click="router.get(route('orders.invoice', order.value.id))"
                        class="w-full flex items-center justify-center gap-2 px-4 py-2 btn-secondary text-sm"
                    >
                        <Save class="w-4 h-4" />
                        Download PDF Invoice
                    </button>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
