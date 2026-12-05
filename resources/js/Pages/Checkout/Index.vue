<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import {
    MapPin, CreditCard, Wallet, Truck, Calendar, ChevronRight, ShieldCheck, Save
} from 'lucide-vue-next';

const page = usePage();
const cart = computed(() => page.props.cart ?? {});

const formatCurrency = (amount) => {
    return new Intl.NumberFormat('en-SA', { style: 'currency', currency: 'SAR' }).format(amount ?? 0);
};

const step = ref(1); // 1: review, 2: confirm, 3: success

const form = useForm({
    shipping_address: '',
    shipping_city: '',
    shipping_postal_code: '',
    delivery_method: 'standard',
    use_wallet: false,
    notes: '',
});

const deliveryMethods = [
    { id: 'standard', label: 'Standard Delivery', price: 0, eta: '3-5 business days', icon: Truck },
    { id: 'express', label: 'Express Delivery', price: 25, eta: '1-2 business days', icon: Truck },
    { id: 'pickup', label: 'Store Pickup', price: 0, eta: 'Same day', icon: Save },
];

const selectedMethod = computed(() => deliveryMethods.find(m => m.id === form.delivery_method));

const itemsSubtotal = computed(() => {
    return (cart.items ?? []).reduce((sum, i) => sum + ((i.unit_price ?? 0) * (i.quantity ?? 1)), 0);
});

const membershipDiscount = computed(() => cart.membership_discount ?? 0);
const couponDiscount = computed(() => cart.coupon_discount ?? 0);
const subtotalAfterDiscounts = computed(() => Math.max(0, itemsSubtotal.value - membershipDiscount.value - couponDiscount.value));
const vatAmount = computed(() => Math.round(subtotalAfterDiscounts.value * 0.15 * 100) / 100);
const shippingCost = computed(() => selectedMethod.value?.price ?? 0);
const grandTotal = computed(() => subtotalAfterDiscounts.value + vatAmount.value + shippingCost.value);

const walletBalance = computed(() => cart.value.wallet_balance ?? 0);
const walletDebit = computed(() => form.use_wallet ? Math.min(walletBalance.value, grandTotal.value) : 0);
const payableAfterWallet = computed(() => Math.max(0, grandTotal.value - walletDebit.value));

const nextStep = () => {
    if (step.value < 3) step.value += 1;
};
const prevStep = () => {
    if (step.value > 1) step.value -= 1;
};

const submitOrder = () => {
    form.post(route('orders.store'), {
        preserveScroll: true,
        onSuccess: () => {
            step.value = 3;
        },
    });
};
</script>

<template>
    <Head title="Checkout" />

    <AppLayout>
        <!-- Progress steps -->
        <div class="mb-6">
            <div class="flex items-center gap-2 text-xs mb-3">
                <div v-for="s in [1, 2, 3]" :key="s" class="flex items-center gap-1.5">
                    <div
                        :class="[
                            'w-6 h-6 rounded-full flex items-center justify-center text-xs font-medium border transition-colors',
                            step.value >= s ? 'bg-brand-solid text-white border-brand' : 'bg-surface-overlay text-text-tertiary border-border',
                        ]"
                    >
                        {{ s }}
                    </div>
                    <span :class="step.value >= s ? 'text-text-primary font-medium' : 'text-text-tertiary'">
                        {{ s === 1 ? 'Review' : s === 2 ? 'Confirm' : 'Success' }}
                    </span>
                    <div v-if="s < 3" class="w-4 h-0.5" :class="step.value > s ? 'bg-brand-solid' : 'bg-surface-overlay'" />
                </div>
            </div>
        </div>

        <!-- Step 1: Review -->
        <div v-if="step.value === 1" class="space-y-6">
            <!-- Shipping address -->
            <div class="card">
                <div class="section-header mb-4">
                    <h2 class="section-title">Shipping Address</h2>
                    <button @click="nextStep" class="text-xs text-brand underline">Change</button>
                </div>
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-medium text-text-secondary mb-1.5">Address</label>
                        <input
                            v-model="form.shipping_address"
                            type="text"
                            placeholder="Street address, building, floor"
                            class="input"
                            :class="{ 'border-status-danger ring-status-danger/20 ring-1': form.errors.shipping_address }"
                            required
                        />
                        <p v-if="form.errors.shipping_address" class="mt-1 text-xs text-status-danger">{{ form.errors.shipping_address }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-text-secondary mb-1.5">City</label>
                            <input
                                v-model="form.shipping_city"
                                type="text"
                                placeholder="e.g. Riyadh"
                                class="input"
                                :class="{ 'border-status-danger ring-status-danger/20 ring-1': form.errors.shipping_city }"
                                required
                            />
                            <p v-if="form.errors.shipping_city" class="mt-1 text-xs text-status-danger">{{ form.errors.shipping_city }}</p>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-text-secondary mb-1.5">Postal Code</label>
                            <input
                                v-model="form.shipping_postal_code"
                                type="text"
                                placeholder="e.g. 12345"
                                class="input"
                                :class="{ 'border-status-danger ring-status-danger/20 ring-1': form.errors.shipping_postal_code }"
                            />
                            <p v-if="form.errors.shipping_postal_code" class="mt-1 text-xs text-status-danger">{{ form.errors.shipping_postal_code }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Delivery method -->
            <div class="card">
                <div class="section-header mb-4">
                    <h2 class="section-title">Delivery Method</h2>
                    <button @click="nextStep" class="text-xs text-brand underline">Change</button>
                </div>
                <div class="space-y-3">
                    <div v-for="method in deliveryMethods" :key="method.id" class="flex items-center gap-3 p-3 rounded-xl border border-border hover:bg-surface-overlay transition-colors cursor-pointer"
                         @click="form.delivery_method = method.id"
                         :class="{ 'bg-brand-soft border-brand': form.delivery_method === method.id }">
                        <component :is="method.icon" class="w-5 h-5 text-text-secondary" />
                        <div class="flex-1">
                            <div class="flex justify-between">
                                <span class="text-sm font-medium text-text-primary">{{ method.label }}</span>
                                <span class="text-xs text-text-tertiary">{{ method.price > 0 ? '+' + formatCurrency(method.price) : 'Free' }}</span>
                            </div>
                            <span class="text-xs text-text-secondary">{{ method.eta }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order summary -->
            <div class="card">
                <div class="section-header mb-4">
                    <h2 class="section-title">Order Summary</h2>
                </div>
                <div class="space-y-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-text-secondary">Subtotal</span>
                        <span class="text-text-primary">{{ formatCurrency(itemsSubtotal.value) }}</span>
                    </div>
                    <div v-if="membershipDiscount.value > 0" class="flex justify-between text-sm">
                        <span class="text-text-secondary">Membership Discount</span>
                        <span class="text-status-success font-medium">- {{ formatCurrency(membershipDiscount.value) }}</span>
                    </div>
                    <div v-if="couponDiscount.value > 0" class="flex justify-between text-sm">
                        <span class="text-text-secondary">Coupon Discount</span>
                        <span class="text-status-success font-medium">- {{ formatCurrency(couponDiscount.value) }}</span>
                    </div>
                    <div class="flex justify-between text-sm border-t border-border pt-2">
                        <span class="text-text-secondary">VAT (15%)</span>
                        <span class="text-text-primary">{{ formatCurrency(vatAmount.value) }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-text-secondary">Delivery</span>
                        <span class="text-text-primary">{{ formatCurrency(shippingCost.value) }}</span>
                    </div>
                </div>
                <div class="border-t border-border pt-4 mb-4">
                    <div class="flex justify-between text-lg font-bold text-text-primary">
                        <span>Total</span>
                        <span>{{ formatCurrency(grandTotal.value) }}</span>
                    </div>
                </div>

                <!-- Wallet option -->
                <div class="pt-4 border-t border-border">
                    <div class="flex items-center gap-2 mb-3">
                        <input
                            id="use-wallet"
                            v-model="form.use_wallet"
                            type="checkbox"
                            class="w-4 h-4 rounded border-border text-brand-solid focus:ring-brand"
                        />
                        <label for="use-wallet" class="text-sm font-medium text-text-primary">
                            Use Wallet Balance
                        </label>
                        <span class="ml-auto text-xs text-text-secondary">
                            Available: {{ formatCurrency(walletBalance.value) }}
                        </span>
                    </div>
                    <div v-if="form.use_wallet" class="p-3 rounded-lg bg-surface-overlay border border-border">
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-text-secondary">Wallet Debit</span>
                            <span class="text-status-success font-medium">- {{ formatCurrency(walletDebit.value) }}</span>
                        </div>
                        <div class="flex justify-between text-sm font-medium">
                            <span class="text-text-primary">Payable</span>
                            <span class="text-text-primary">{{ formatCurrency(payableAfterWallet.value) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Step 2: Confirm -->
        <div v-if="step.value === 2" class="space-y-6">
            <div class="card">
                <div class="section-header mb-4">
                    <h2 class="section-title">Review Order</h2>
                </div>
                <div class="flex justify-between items-start mb-4">
                    <button @click="prevStep" class="text-xs text-text-secondary underline">Edit details</button>
                    <span class="text-xs text-text-tertiary">Step 2 of 3</span>
                </div>
                <div class="space-y-4">
                    <!-- Address summary -->
                    <div class="p-3 rounded-lg bg-surface-overlay border border-border">
                        <div class="flex items-center gap-2 mb-2">
                            <MapPin class="w-4 h-4 text-text-tertiary" />
                            <span class="text-xs font-semibold text-text-primary uppercase tracking-wide">Shipping To</span>
                        </div>
                        <p class="text-sm text-text-secondary">{{ form.shipping_address }}</p>
                        <p class="text-sm text-text-secondary">{{ form.shipping_city }}, {{ form.shipping_postal_code }}</p>
                    </div>
                    <!-- Delivery summary -->
                    <div class="p-3 rounded-lg bg-surface-overlay border border-border">
                        <div class="flex items-center gap-2 mb-2">
                            <Truck class="w-4 h-4 text-text-tertiary" />
                            <span class="text-xs font-semibold text-text-primary uppercase tracking-wide">Delivery</span>
                        </div>
                        <p class="text-sm text-text-secondary">{{ selectedMethod.value.label }} — {{ selectedMethod.value.eta }}</p>
                    </div>
                </div>
            </div>

            <!-- Items list -->
            <div class="card max-h-96 overflow-y-auto">
                <div class="section-header mb-3">
                    <h2 class="section-title">Items</h2>
                </div>
                <div v-for="item in cart.items" :key="item.id" class="flex gap-3 py-3 border-b border-border last:border-0">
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

            <!-- Totals -->
            <div class="card">
                <div class="space-y-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-text-secondary">Subtotal</span>
                        <span class="text-text-primary">{{ formatCurrency(itemsSubtotal.value) }}</span>
                    </div>
                    <div v-if="membershipDiscount.value > 0" class="flex justify-between text-sm">
                        <span class="text-text-secondary">Membership Discount</span>
                        <span class="text-status-success font-medium">- {{ formatCurrency(membershipDiscount.value) }}</span>
                    </div>
                    <div v-if="couponDiscount.value > 0" class="flex justify-between text-sm">
                        <span class="text-text-secondary">Coupon Discount</span>
                        <span class="text-status-success font-medium">- {{ formatCurrency(couponDiscount.value) }}</span>
                    </div>
                    <div class="flex justify-between text-sm border-t border-border pt-2">
                        <span class="text-text-secondary">VAT (15%)</span>
                        <span class="text-text-primary">{{ formatCurrency(vatAmount.value) }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-text-secondary">Delivery</span>
                        <span class="text-text-primary">{{ formatCurrency(shippingCost.value) }}</span>
                    </div>
                    <div v-if="walletDebit.value > 0" class="flex justify-between text-sm text-status-success">
                        <span class="text-text-secondary">Wallet Debit</span>
                        <span class="font-medium">- {{ formatCurrency(walletDebit.value) }}</span>
                    </div>
                    <div class="border-t border-border pt-2">
                        <div class="flex justify-between text-lg font-bold text-text-primary">
                            <span>Total to Pay</span>
                            <span>{{ formatCurrency(payableAfterWallet.value) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex gap-3">
                <button @click="prevStep" class="btn-secondary flex-1">Back</button>
                <button @click="submitOrder" :disabled="form.processing" class="btn-primary flex-1">
                    <span v-if="!form.processing">Place Order</span>
                    <span v-else class="flex items-center gap-2">
                        <svg class="animate-spin w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                        Placing...
                    </span>
                </button>
            </div>
        </div>

        <!-- Step 3: Success (redirect) -->
        <div v-if="step.value === 3" class="text-center py-20">
            <ShieldCheck class="w-16 h-16 text-status-success mx-auto mb-6" />
            <h2 class="text-xl font-bold text-text-primary mb-2">Order Placed!</h2>
            <p class="text-sm text-text-secondary mb-6">Thank you for your purchase. You'll receive a confirmation shortly.</p>
            <Link :href="route('orders.index')" class="btn-primary px-6 py-2">View My Orders</Link>
        </div>
    </AppLayout>
</template>
