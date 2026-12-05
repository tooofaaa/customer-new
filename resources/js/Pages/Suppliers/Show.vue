<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();

const supplier = computed(() => page.props.supplier ?? {});
const products = computed(() => page.props.products ?? []);
const reviews = computed(() => page.props.reviews ?? []);
const policies = computed(() => page.props.policies ?? {});
</script>

<template>
    <Head :title="`${supplier.name || 'Supplier'} - Supplier Profile`" />

    <AppLayout>
        <div class="mb-6">
            <h1 class="text-xl font-bold text-text-primary">{{ supplier.name || 'Supplier Profile' }}</h1>
            <p class="text-sm text-text-secondary mt-1">
                {{ supplier.email || '' }}
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
            <!-- Supplier info -->
            <div class="lg:col-span-1 card">
                <div class="section-header mb-4">
                    <h2 class="section-title">Supplier Details</h2>
                </div>
                <dl class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-text-secondary">Status</dt>
                        <dd class="text-text-primary font-medium">{{ supplier.status }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-text-secondary">City</dt>
                        <dd class="text-text-primary">{{ supplier.city }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-text-secondary">VAT Number</dt>
                        <dd class="text-text-primary">{{ supplier.vat_number || '—' }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-text-secondary">CR Number</dt>
                        <dd class="text-text-primary">{{ supplier.cr_number || '—' }}</dd>
                    </div>
                </dl>
            </div>

            <!-- Product catalog -->
            <div class="lg:col-span-3">
                <div class="flex justify-between items-end mb-4">
                    <h2 class="text-lg font-bold text-text-primary">Product Catalog</h2>
                </div>

                <div v-if="products.data && products.data.length" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div v-for="product in products.data" :key="product.id" class="card p-4">
                        <h3 class="text-sm font-medium text-text-primary line-clamp-1 mb-1">{{ product.name }}</h3>
                        <p class="text-xs text-text-tertiary mb-2">SKU: {{ product.sku }}</p>
                        <div class="flex justify-between items-baseline mb-3">
                            <span class="text-sm font-bold text-text-primary">{{ product.price }} SAR</span>
                            <span v-if="product.stock_qty > 0" class="text-xs text-status-success">In Stock</span>
                            <span v-else class="text-xs text-status-danger">Out of Stock</span>
                        </div>
                    </div>
                </div>

                <div v-else class="text-center py-10 text-text-tertiary">
                    <p>No products available from this supplier.</p>
                </div>
            </div>
        </div>

        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-6">
            <!-- Reviews -->
            <div class="card">
                <div class="section-header mb-4">
                    <h2 class="section-title">Reviews</h2>
                </div>
                <div v-if="reviews.length" class="space-y-4">
                    <div v-for="r in reviews" :key="r.id" class="p-3 border border-border rounded-lg">
                        <p class="text-sm text-text-secondary">{{ r.body_en }}</p>
                    </div>
                </div>
                <div v-else class="text-center py-6 text-text-tertiary text-sm">
                    No reviews yet.
                </div>
            </div>

            <!-- Policies -->
            <div class="card">
                <div class="section-header mb-4">
                    <h2 class="section-title">Policies</h2>
                </div>
                <ul class="text-sm space-y-2 text-text-secondary">
                    <li v-for="(policy, key) in policies" :key="key" class="flex gap-2">
                        <span class="font-medium text-text-primary capitalize">{{ key.replace('_', ' ') }}:</span>
                        <span>{{ policy }}</span>
                    </li>
                </ul>
            </div>
        </div>
    </AppLayout>
</template>
