<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import {
    ShoppingCart, Trash2, Plus, Minus, CreditCard, Tag, ShieldCheck, Truck, Percent, Mail, Link as LinkIcon
} from 'lucide-vue-next';

const page = usePage();
const cart = computed(() => page.props.cart ?? {});

const formatCurrency = (amount) => {
    return new Intl.NumberFormat('en-SA', { style: 'currency', currency: 'SAR' }).format(amount ?? 0);
};

const couponForm = useForm({
    code: '',
});

const applyCoupon = () => {
    router.post(route('cart.coupon.apply'), { code: couponForm.code }, {
        preserveScroll: true,
        onSuccess: () => {
            couponForm.code = '';
        },
    });
};

const removeCoupon = () => {
    router.delete(route('cart.coupon.remove'));
};

const updateQty = (itemId, delta) => {
    router.patch(route('cart.update', { item: itemId }), { quantity: Math.max(0, (cart.value.items?.find(i => i.id === itemId)?.quantity ?? 1) + delta) }, {
        preserveScroll: true,
    });
};

const removeItem = (itemId) => {
    router.delete(route('cart.remove', { item: itemId }), {
        preserveScroll: true,
    });
};

const suppliers = computed(() => {
    const map = new Map();
    (cart.value.items ?? []).forEach(item => {
        const sid = item.supplier_id;
        if (!map.has(sid)) map.set(sid, { name: item.supplier_name, items: [], subtotal: 0 });
        const g = map.get(sid);
        g.items.push(item);
        g.subtotal += (item.unit_price ?? 0) * (item.quantity ?? 1);
    });
    return Array.from(map.values());
});

const itemsSubtotal = computed(() => {
    return (cart.value.items ?? []).reduce((sum, i) => sum + ((i.unit_price ?? 0) * (i.quantity ?? 1)), 0);
});

const membershipDiscount = computed(() => cart.value.membership_discount ?? 0);
const couponDiscount = computed(() => cart.value.coupon_discount ?? 0);
const vatAmount = computed(() => cart.value.vat_amount ?? 0);
const grandTotal = computed(() => cart.value.total ?? 0);
const subtotalAfterDiscounts = computed(() => Math.max(0, itemsSubtotal.value - membershipDiscount.value - couponDiscount.value));
</script>

<template>
    <Head title="Shopping Cart" />

    <AppLayout>
        <div class="mb-6">
            <h1 class="text-xl font-bold text-text-primary">Shopping Cart</h1>
            <p class="text-sm text-text-secondary mt-1">Review your items before checkout.</p>
        </div>

        <div v-if="!(cart.items && cart.items.length)" class="text-center py-20">
            <ShoppingCart class="w-12 h-12 text-text-tertiary mx-auto mb-4" />
            <h2 class="text-base font-semibold text-text-primary mb-1">Your cart is empty</h2>
            <p class="text-sm text-text-secondary mb-6">Looks like you haven't added anything yet.</p>
            <Link :href="route('products.index')" class="btn-primary px-6 py-2">Start Shopping</Link>
        </div>

        <div v-else class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Cart items -->
            <div class="lg:col-span-2 space-y-4">
                <div v-for="group in suppliers" :key="group.name" class="card">
                    <div class="flex items-center gap-2 mb-4 border-b border-border pb-2">
                        <Building2 class="w-4 h-4 text-text-tertiary" />
                        <span class="text-sm font-semibold text-text-primary">{{ group.name }}</span>
                        <span class="ml-auto text-xs text-text-tertiary">
                            Subtotal: {{ formatCurrency(group.subtotal) }}
                        </span>
                    </div>
                    <div v-for="item in group.items" :key="item.id" class="flex gap-3 py-3 border-b border-border last:border-0">
                        <div class="relative w-16 h-16 flex-shrink-0 overflow-hidden rounded-lg bg-surface-overlay">
                            <img :src="item.image_url || '/images/placeholder.png'" :alt="item.name" class="w-full h-full object-cover" />
                        </div>
                        <div class="flex-1 min-w-0">
                            <Link :href="route('products.show', item)" class="block">
                                <h3 class="text-sm font-medium text-text-primary line-clamp-1 mb-0.5">{{ item.name }}</h3>
                            </Link>
                            <p class="text-xs text-text-tertiary">{{ item.variant_name ?? 'Default variant' }}</p>
                            <p class="text-xs text-text-tertiary">SKU: {{ item.sku }}</p>
                        </div>
                        <div class="flex flex-col items-end gap-2">
                            <div class="flex items-baseline gap-1">
                                <span class="text-sm font-medium text-text-primary">{{ formatCurrency(item.unit_price) }}</span>
                                <span class="text-xs text-text-tertiary">each</span>
                            </div>
                            <div class="flex items-center gap-1">
                                <button
                                    @click="updateQty(item.id, -1)"
                                    :disabled="item.quantity <= 1"
                                    class="btn-secondary w-7 h-7 flex items-center justify-center text-xs p-0"
                                >
                                    <Minus class="w-3 h-3" />
                                </button>
                                <span class="text-xs font-medium text-text-primary min-w-[20px] text-center">{{ item.quantity }}</span>
                                <button
                                    @click="updateQty(item.id, 1)"
                                    class="btn-secondary w-7 h-7 flex items-center justify-center text-xs p-0"
                                >
                                    <Plus class="w-3 h-3" />
                                </button>
                            </div>
                            <button @click="removeItem(item.id)" class="text-xs text-status-danger hover:underline">Remove</button>
                        </div>
                    </div>
                </div>

                <!-- Coupon section -->
                <div class="card">
                    <div class="section-header">
                        <h2 class="section-title">Promo Code</h2>
                    </div>
                    <div class="flex gap-2">
                        <input
                            v-model="couponForm.code"
                            type="text"
                            placeholder="Enter coupon code"
                            class="input flex-1"
                            :class="{ 'border-status-danger ring-status-danger/20 ring-1': couponForm.errors.code }"
                        />
                        <p v-if="couponForm.errors.code" class="absolute -bottom-8 left-0 text-xs text-status-danger">{{ couponForm.errors.code }}</p>
                        <button @click="applyCoupon" :disabled="couponForm.processing || !couponForm.code" class="btn-primary px-4 py-2 whitespace-nowrap">
                            Apply
                        </button>
                    </div>
                    <div v-if="cart.coupon_code" class="mt-3 flex items-center justify-between px-3 py-2 bg-status-info/10 border border-status-info/20 rounded-lg">
                        <span class="text-xs font-medium text-text-primary">{{ cart.coupon_code }}</span>
                        <button @click="removeCoupon" class="text-xs text-status-danger hover:underline">Remove</button>
                    </div>
                </div>
            </div>

            <!-- Order summary -->
            <div class="lg:col-span-1">
                <div class="card sticky top-6">
                    <div class="section-header mb-5">
                        <h2 class="section-title">Order Summary</h2>
                    </div>

                    <div class="space-y-3 mb-5">
                        <div class="flex justify-between text-sm">
                            <span class="text-text-secondary">Subtotal</span>
                            <span class="text-text-primary">{{ formatCurrency(itemsSubtotal) }}</span>
                        </div>
                        <div v-if="membershipDiscount > 0" class="flex justify-between text-sm">
                            <span class="text-text-secondary">Membership Discount</span>
                            <span class="text-status-success font-medium">- {{ formatCurrency(membershipDiscount) }}</span>
                        </div>
                        <div v-if="couponDiscount > 0" class="flex justify-between text-sm">
                            <span class="text-text-secondary">Coupon Discount</span>
                            <span class="text-status-success font-medium">- {{ formatCurrency(couponDiscount) }}</span>
                        </div>
                        <div class="flex justify-between text-sm border-t border-border pt-2">
                            <span class="text-text-secondary">VAT ({{ cart.vat_rate ?? 15 }}%)</span>
                            <span class="text-text-primary">{{ formatCurrency(vatAmount) }}</span>
                        </div>
                    </div>

                    <div class="border-t border-border pt-4 mb-5">
                        <div class="flex justify-between text-base font-bold text-text-primary">
                            <span>Total</span>
                            <span>{{ formatCurrency(grandTotal) }}</span>
                        </div>
                    </div>

                    <div v-if="cart.min_order_warning" class="mb-5 p-3 rounded-lg bg-status-warning/10 border border-status-warning/20">
                        <p class="text-xs text-status-warning">
                            {{ cart.min_order_warning }}
                        </p>
                    </div>

                    <Link :href="route('checkout.index')" class="btn-primary w-full py-3 text-base flex items-center justify-center gap-2">
                        Proceed to Checkout <ShoppingCart class="w-4 h-4" />
                    </Link>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
