<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';
import {
    Image, ShoppingCart, TrendingUp, ShieldCheck, Truck, Star, Clock, ChevronLeft, Plus, Minus, X
} from 'lucide-vue-next';

const props = defineProps({
    product: Object,
    reviews: Array,
});

const formatCurrency = (amount) => {
    return new Intl.NumberFormat('en-SA', { style: 'currency', currency: 'SAR' }).format(amount ?? 0);
};

const stockStatus = computed(() => {
    const stock = props.product?.stock ?? 0;
    if (stock === 0) return { text: 'Out of Stock', class: 'badge-danger' };
    if (stock <= 10) return { text: 'Low Stock (' + stock + ' left)', class: 'badge-warning' };
    return { text: 'In Stock', class: 'badge-success' };
});

const images = computed(() => {
    const img = props.product?.image_url ? [props.product.image_url] : [];
    const more = props.product?.additional_images ?? [];
    return [...img, ...more];
});

const mainImage = ref(images.value[0] || '/images/placeholder.png');

const form = useForm({
    quantity: 1,
    variant_id: props.product?.default_variant_id ?? null,
});

const addToCart = () => {
    router.post(route('cart.add'), {
        product_id: props.product.id,
        variant_id: form.variant_id,
        quantity: form.quantity,
    }, {
        onSuccess: () => {
            // Could open a cart drawer or show toast
        },
    });
};
</script>

<template>
    <Head title="{{ product.name }} — Product Details" />

    <AppLayout>
        <nav class="mb-6 flex items-center gap-1 text-xs">
            <Link :href="route('products.index')" class="text-text-tertiary hover:text-text-primary">Catalog</Link>
            <ChevronLeft class="w-3 h-3 text-text-tertiary" />
            <span class="text-text-secondary">{{ product.name }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Image gallery -->
            <div class="lg:col-span-5">
                <div class="relative aspect-square overflow-hidden rounded-xl bg-surface-overlay border border-border mb-4 group">
                    <img
                        :src="mainImage"
                        :alt="product.name"
                        class="w-full h-full object-cover cursor-pointer hover:scale-105 transition-transform duration-300"
                        @click="mainImage = mainImage"
                    />
                    <button v-if="images.length > 1" class="absolute top-2 right-2 bg-white/90 backdrop-blur p-2 rounded-full text-text-primary hover:bg-white transition-colors">
                        <X class="w-4 h-4" />
                    </button>
                </div>
                <div v-if="images.length > 1" class="flex gap-2 overflow-x-auto pb-2">
                    <button
                        v-for="(img, i) in images"
                        :key="i"
                        @click="mainImage = img"
                        class="flex-shrink-0 w-12 h-12 rounded-lg overflow-hidden border border-border bg-surface-overlay group relative"
                    >
                        <img :src="img" class="w-full h-full object-cover group-hover:opacity-70 transition-opacity" />
                        <div v-if="mainImage === img" class="absolute inset-0 border-2 border-brand rounded-lg pointer-events-none" />
                    </button>
                </div>
            </div>

            <!-- Product details -->
            <div class="lg:col-span-7 flex flex-col">
                <div class="flex-1">
                    <div class="flex flex-col lg:flex-row lg:items-start gap-6">
                        <div class="flex-1">
                            <h1 class="text-2xl font-bold text-text-primary mb-2">{{ product.name }}</h1>
                            <div class="flex items-center gap-2 mb-3">
                                <ShieldCheck class="w-4 h-4 text-status-success" />
                                <span class="text-xs font-medium text-text-secondary uppercase tracking-wide">Verified Supplier</span>
                                <span class="text-xs text-text-tertiary">· {{ product.supplier_name ?? '' }}</span>
                            </div>

                            <div class="mb-4">
                                <div class="flex items-baseline gap-2">
                                    <span class="text-2xl font-bold text-text-primary">{{ formatCurrency(product.price) }}</span>
                                    <span v-if="product.compare_price" class="text-lg text-text-tertiary line-through">{{ formatCurrency(product.compare_price) }}</span>
                                    <span v-if="product.discount_percentage" class="text-xs font-medium bg-status-success/10 text-status-success px-2 py-0.5 rounded">
                                        Save {{ product.discount_percentage }}%
                                    </span>
                                </div>
                                <p class="text-xs text-text-tertiary mt-1">Includes VAT</p>
                            </div>

                            <!-- Stock -->
                            <div class="mb-5">
                                <span :class="stockStatus.class" class="badge text-xs">
                                    {{ stockStatus.text }}
                                </span>
                            </div>

                            <!-- Variant selector -->
                            <div v-if="product.variants && product.variants.length" class="mb-5">
                                <label class="block text-xs font-medium text-text-secondary mb-2">Select Variant</label>
                                <div class="flex gap-2">
                                    <button
                                        v-for="variant in product.variants"
                                        :key="variant.id"
                                        @click="form.variant_id = variant.id"
                                        class="px-3 py-2 rounded-lg text-xs font-medium border transition-colors"
                                        :class="{
                                            'bg-brand-solid text-white border-brand': form.variant_id === variant.id,
                                            'bg-surface-overlay text-text-secondary border-border hover:bg-surface-sunken': form.variant_id !== variant.id,
                                        }"
                                    >
                                        {{ variant.name }} {{ variant.price_adjustment ? '+' + formatCurrency(variant.price_adjustment) : '' }}
                                    </button>
                                </div>
                            </div>

                            <!-- Quantity -->
                            <div class="mb-6">
                                <label class="block text-xs font-medium text-text-secondary mb-2">Quantity</label>
                                <div class="flex items-center gap-2 w-24">
                                    <button
                                        @click="form.quantity = Math.max(1, form.quantity - 1)"
                                        :disabled="form.quantity <= 1"
                                        class="btn-secondary w-8 h-8 flex items-center justify-center text-xs"
                                    >
                                        <Minus class="w-3 h-3" />
                                    </button>
                                    <input
                                        v-model.number="form.quantity"
                                        type="number"
                                        min="1"
                                        class="input w-8 h-8 text-center"
                                    />
                                    <button
                                        @click="form.quantity = form.quantity + 1"
                                        class="btn-secondary w-8 h-8 flex items-center justify-center text-xs"
                                    >
                                        <Plus class="w-3 h-3" />
                                    </button>
                                </div>
                            </div>

                            <!-- Add to cart -->
                            <button
                                @click="addToCart"
                                :disabled="stockStatus.text === 'Out of Stock' || form.processing"
                                class="btn-primary w-full py-3 text-base flex items-center justify-center gap-2"
                            >
                                <span v-if="!form.processing">
                                    <ShoppingCart class="w-5 h-5" />
                                    <span>Add to Cart</span>
                                </span>
                                <span v-else class="flex items-center gap-2">
                                    <svg class="animate-spin w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                    </svg>
                                    Adding...
                                </span>
                            </button>
                        </div>

                        <div class="lg:hidden w-1/3">
                            <!-- Specs on mobile -->
                            <div v-if="product.specifications" class="card mb-4">
                                <h3 class="text-xs font-semibold text-text-secondary uppercase tracking-wide mb-3">Specifications</h3>
                                <div class="space-y-2">
                                    <div v-for="(val, key) in product.specifications" :key="key" class="border-b border-border pb-2 last:border-0">
                                        <span class="text-xs text-text-tertiary block">{{ key }}</span>
                                        <span class="text-sm text-text-primary">{{ val }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Specs sidebar on desktop -->
                <div v-if="product.specifications" class="lg:block hidden mt-6 lg:mt-0 card p-5">
                    <h3 class="text-xs font-semibold text-text-secondary uppercase tracking-wide mb-3">Specifications</h3>
                    <div class="space-y-2">
                        <div v-for="(val, key) in product.specifications" :key="key" class="border-b border-border pb-2 last:border-0">
                            <span class="text-xs text-text-tertiary block">{{ key }}</span>
                            <span class="text-sm text-text-primary">{{ val }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reviews section -->
        <div v-if="reviews && reviews.length" class="mt-10 card">
            <div class="section-header mb-4">
                <h2 class="section-title">Customer Reviews</h2>
                <span class="text-xs text-text-secondary">{{ reviews.length }} reviews</span>
            </div>
            <div class="space-y-4">
                <div v-for="review in reviews" :key="review.id" class="border-b border-border pb-3 last:border-0 pt-3 first:pt-0">
                    <div class="flex items-center gap-2 mb-1">
                        <span class="text-xs font-medium text-text-primary">{{ review.customer_name }}</span>
                        <div class="flex gap-0.5">
                            <Star v-for="n in 5" :key="n" :class="['w-3 h-3', n <= review.rating ? 'text-status-warning' : 'text-text-tertiary']" />
                        </div>
                        <span class="text-xs text-text-tertiary">{{ review.created_at }}</span>
                    </div>
                    <p class="text-xs text-text-secondary">{{ review.comment }}</p>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
