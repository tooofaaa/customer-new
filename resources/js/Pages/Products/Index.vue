<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import {
    Search, Filter, LayoutList, LayoutGrid, Package, Truck, ShieldCheck, Clock, Plus, ArrowUpRight
} from 'lucide-vue-next';

const page = usePage();
// Handle both paginated object {data:[...]} and plain array
const products = computed(() => {
    const p = page.props.products;
    if (!p) return [];
    return Array.isArray(p) ? p : (p.data ?? []);
});
const productsPagination = computed(() => page.props.products?.meta ?? page.props.products ?? null);
const filters = computed(() => page.props.filters ?? {});

const viewMode = ref('grid');
const searchQuery = ref('');
const showFilters = ref(false);

const formatCurrency = (amount) => {
    return new Intl.NumberFormat('en-SA', { style: 'currency', currency: 'SAR' }).format(amount ?? 0);
};

const stockBadge = (stock) => {
    if (stock === 0) return { text: 'Out of Stock', class: 'badge-danger' };
    if (stock <= 10) return { text: 'Low Stock', class: 'badge-warning' };
    return { text: 'In Stock', class: 'badge-success' };
};

const filteredProducts = computed(() => {
    let list = products.value;
    if (searchQuery.value) {
        const q = searchQuery.value.toLowerCase();
        list = list.filter(p => (p.name?.toLowerCase().includes(q)) || (p.sku?.toLowerCase().includes(q)));
    }
    if (filters.value.category) {
        list = list.filter(p => p.category === filters.value.category);
    }
    return list;
});

const categories = computed(() => {
    const cats = new Set();
    products.value.forEach(p => { if (p.category) cats.add(p.category); });
    return Array.from(cats).sort();
});
</script>

<template>
    <Head title="Product Catalog" />

    <AppLayout>
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold text-text-primary">Product Catalog</h1>
                <p class="text-sm text-text-secondary mt-1">Browse products from verified suppliers.</p>
            </div>
            <button @click="showFilters = !showFilters" class="btn-ghost flex items-center gap-2 px-3 py-2 rounded-lg">
                <Filter class="w-4 h-4" />
                <span class="text-sm hidden sm:inline">Filters</span>
            </button>
        </div>

        <!-- Filter sidebar (mobile overlay style) -->
        <div v-if="showFilters" class="fixed inset-0 z-40 flex">
            <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="showFilters = false" />
            <aside class="relative w-full max-w-md bg-surface-raised border-l border-border shadow-lg flex flex-col">
                <div class="flex items-center justify-between px-6 py-4 border-b border-border">
                    <h3 class="text-base font-semibold text-text-primary">Filters</h3>
                    <button @click="showFilters = false" class="text-text-tertiary hover:text-text-primary">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                <div class="p-6 overflow-y-auto flex-1">
                    <div class="mb-6">
                        <label class="block text-xs font-medium text-text-secondary mb-2">Category</label>
                        <div class="space-y-2">
                            <button
                                v-for="cat in categories"
                                :key="cat"
                                @click="filters.category = cat"
                                class="w-full text-left px-3 py-2 rounded-lg text-sm text-text-secondary hover:bg-surface-overlay transition-colors"
                                :class="{ 'bg-brand-soft text-brand': filters.category === cat }"
                            >
                                {{ cat }}
                            </button>
                        </div>
                    </div>
                    <div class="mb-6">
                        <label class="block text-xs font-medium text-text-secondary mb-2">Price Range</label>
                        <div class="grid grid-cols-2 gap-3">
                            <input
                                v-model.number="filters.min_price"
                                type="number"
                                placeholder="Min"
                                class="input text-sm"
                            />
                            <input
                                v-model.number="filters.max_price"
                                type="number"
                                placeholder="Max"
                                class="input text-sm"
                            />
                        </div>
                    </div>
                    <div class="flex gap-2 pt-4 border-t border-border">
                        <button @click="showFilters = false" class="flex-1 btn-secondary py-2">Clear</button>
                        <button @click="showFilters = false" class="flex-1 btn-primary py-2">Apply</button>
                    </div>
                </div>
            </aside>
        </div>

        <!-- Search bar -->
        <div class="relative mb-6 max-w-md">
            <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-text-tertiary" />
            <input
                v-model="searchQuery"
                type="text"
                placeholder="Search products..."
                class="input pl-9 py-2"
            />
        </div>

        <!-- View toggle + product count -->
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-2">
                <button @click="viewMode = 'grid'" :class="{ 'text-brand': viewMode === 'grid', 'text-text-secondary': viewMode !== 'grid' }" class="p-2 rounded-lg hover:bg-surface-overlay">
                    <LayoutGrid class="w-5 h-5" />
                </button>
                <button @click="viewMode = 'list'" :class="{ 'text-brand': viewMode === 'list', 'text-text-secondary': viewMode !== 'list' }" class="p-2 rounded-lg hover:bg-surface-overlay">
                    <LayoutList class="w-5 h-5" />
                </button>
            </div>
            <span class="text-sm text-text-tertiary">{{ filteredProducts.length }} products found</span>
        </div>

        <!-- Products Grid -->
        <div v-if="viewMode === 'grid'" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
            <div v-for="product in filteredProducts" :key="product.id" class="card flex flex-col h-full group">
                <div class="relative aspect-square overflow-hidden rounded-lg bg-surface-overlay mb-3">
                    <img
                        :src="product.image_url || '/images/placeholder.png'"
                        :alt="product.name"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                    />
                    <span class="absolute top-2 right-2 px-2 py-1 rounded-md text-xs font-medium bg-surface-raised text-text-primary border border-border">
                        {{ product.sku }}
                    </span>
                </div>
                <div class="flex-1">
                    <Link :href="route('products.show', product)" class="block">
                        <h3 class="text-base font-semibold text-text-primary line-clamp-2 mb-1">{{ product.name }}</h3>
                        <p class="text-xs text-text-tertiary mb-2">{{ product.supplier_name ?? 'Verified Supplier' }}</p>
                    </Link>
                    <div class="flex items-baseline gap-2 mb-3">
                        <span class="text-lg font-bold text-text-primary">{{ formatCurrency(product.price) }}</span>
                        <span v-if="product.compare_price" class="text-xs text-text-tertiary line-through">{{ formatCurrency(product.compare_price) }}</span>
                    </div>
                    <div class="mb-3">
                        <span :class="stockBadge(product.stock).class">{{ stockBadge(product.stock).text }}</span>
                    </div>
                    <button
                        @click.prevent="router.post(route('cart.add', { product: product.id }))"
                        class="btn-primary w-full py-2 text-sm flex items-center justify-center gap-2"
                    >
                        <Plus class="w-4 h-4" /> Add to Cart
                    </button>
                </div>
            </div>
        </div>

        <!-- Products List -->
        <div v-else class="space-y-2">
            <div v-for="product in filteredProducts" :key="product.id" class="card flex items-center gap-4 p-4 group">
                <div class="relative w-20 h-20 flex-shrink-0 overflow-hidden rounded-lg bg-surface-overlay">
                    <img
                        :src="product.image_url || '/images/placeholder.png'"
                        :alt="product.name"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                    />
                    <span class="absolute top-1 right-1 px-2 py-0.5 rounded-md text-[10px] font-medium bg-surface-raised text-text-primary border border-border">
                        {{ product.sku }}
                    </span>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-baseline gap-2 mb-1">
                        <Link :href="route('products.show', product)" class="block">
                            <h3 class="text-base font-semibold text-text-primary line-clamp-1">{{ product.name }}</h3>
                        </Link>
                        <span class="text-xs text-text-tertiary">{{ product.supplier_name ?? 'Verified Supplier' }}</span>
                    </div>
                    <p class="text-xs text-text-tertiary mb-2 line-clamp-2">{{ product.description ?? '' }}</p>
                    <div class="flex items-baseline gap-2 mb-3">
                        <span class="text-lg font-bold text-text-primary">{{ formatCurrency(product.price) }}</span>
                    </div>
                    <span :class="stockBadge(product.stock).class" class="badge text-xs">
                        {{ stockBadge(product.stock).text }}
                    </span>
                </div>
                <div class="flex items-center gap-2">
                    <button
                        @click.prevent="router.post(route('cart.add', { product: product.id }))"
                        class="btn-primary px-4 py-2 text-sm flex items-center gap-2"
                    >
                        <Plus class="w-4 h-4" /> Add
                    </button>
                </div>
            </div>
        </div>

        <div v-if="filteredProducts.length === 0" class="text-center py-16">
            <Package class="w-10 h-10 text-text-tertiary mx-auto mb-3" />
            <p class="text-sm text-text-secondary">No products match your filters.</p>
        </div>
    </AppLayout>
</template>
