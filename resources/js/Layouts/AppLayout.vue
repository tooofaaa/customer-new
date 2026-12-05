<script setup>
import { ref, computed, onMounted } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { echo } from '../echo';
import {
    LayoutDashboard, Package, ShoppingCart, Wallet, Star,
    Warehouse, Users, Settings, LogOut, Search,
    ChevronRight, Menu, X, Building2, FileText,
    TrendingUp, HelpCircle, User
} from 'lucide-vue-next';
import ThemeToggle from '@/Components/Layout/ThemeToggle.vue';
import NotificationDropdown from '@/Components/Layout/NotificationDropdown.vue';

const page = usePage();
const user = computed(() => page.props.auth?.user ?? {});

const sidebarOpen = ref(false);
const panelOpen = ref(true);
const activeSection = ref('dashboard');

const sections = [
    {
        id: 'dashboard',
        icon: LayoutDashboard,
        label: 'Dashboard',
        href: route('dashboard'),
        items: []
    },
    {
        id: 'products',
        icon: Package,
        label: 'Products',
        items: [
            { label: 'Browse Catalog',  href: route('products.index') },
            { label: 'Suppliers',       href: route('products.index') },
            { label: 'Wishlist',        href: route('products.index') },
            { label: 'Reorder Lists',   href: route('products.index') },
        ]
    },
    {
        id: 'orders',
        icon: ShoppingCart,
        label: 'Orders',
        items: [
            { label: 'My Orders',   href: route('orders.index') },
            { label: 'Pending',     href: route('orders.index') },
            { label: 'Returns',     href: route('orders.index') },
        ]
    },
    {
        id: 'wallet',
        icon: Wallet,
        label: 'Wallet',
        items: [
            { label: 'Balance',         href: route('wallet.index') },
            { label: 'Transactions',    href: route('wallet.index') },
            { label: 'Top Up',          href: route('wallet.index') },
            { label: 'Withdraw',        href: route('wallet.index') },
        ]
    },
    {
        id: 'membership',
        icon: Star,
        label: 'Membership',
        items: [
            { label: 'My Tier',     href: route('membership.index') },
            { label: 'Benefits',    href: route('membership.index') },
            { label: 'Progress',    href: route('membership.index') },
        ]
    },
    {
        id: 'warehouse',
        icon: Warehouse,
        label: 'Warehouse',
        items: [
            { label: 'Book Space',  href: route('warehouse.index') },
            { label: 'My Bookings', href: route('warehouse.index') },
        ]
    },
    {
        id: 'support',
        icon: HelpCircle,
        label: 'Support',
        items: [
            { label: 'Tickets',         href: route('support.index') },
            { label: 'Create Ticket',   href: route('support.index') },
        ]
    },
];

const activeItems = computed(() => {
    const s = sections.find(s => s.id === activeSection.value);
    return s?.items ?? [];
});

// Auto-detect active section from current URL
function detectSectionFromUrl() {
    const path = window.location.pathname;
    if (path.startsWith('/products') || path.startsWith('/suppliers')) return 'products';
    if (path.startsWith('/orders') || path.startsWith('/checkout') || path.startsWith('/cart')) return 'orders';
    if (path.startsWith('/wallet')) return 'wallet';
    if (path.startsWith('/membership')) return 'membership';
    if (path.startsWith('/warehouse')) return 'warehouse';
    if (path.startsWith('/support') || path.startsWith('/notifications')) return 'support';
    return 'dashboard';
}

function setSection(id) {
    activeSection.value = id;
    const s = sections.find(s => s.id === id);
    if (s?.items?.length === 0 && s.href) {
        router.visit(s.href);
    }
}

function logout() {
    router.post(route('logout'));
}

onMounted(() => {
    // Set active section based on current URL
    activeSection.value = detectSectionFromUrl();

    const id = user.value?.id;
    if (!id) {
        return;
    }

    const listen = (channel, event, handler) => {
        echo.channel(channel).listen(event, handler);
    };

    // Customer-facing realtime channels.
    listen(`customer:orders:${id}`, 'OrderStatusChanged', (e) => {
        console.log('[echo] customer:orders', e);
    });
    listen(`customer:wallet:${id}`, 'WalletTransactionCreated', (e) => {
        console.log('[echo] customer:wallet', e);
    });
    listen(`customer:membership:${id}`, 'MembershipUpdated', (e) => {
        console.log('[echo] customer:membership', e);
    });

    // Supplier-facing realtime channels (same portal user id).
    listen(`supplier:orders:${id}`, 'OrderCreated', (e) => {
        console.log('[echo] supplier:orders', e);
    });
    listen(`supplier:wallet:${id}`, 'WalletTransactionCreated', (e) => {
        console.log('[echo] supplier:wallet', e);
    });
    listen(`supplier:verification:${id}`, 'VerificationApproved', (e) => {
        console.log('[echo] supplier:verification', e);
    });

    // Warehouse zone capacity (global channels, no user id).
    echo.channel('customer:warehouse:zones').listen('WarehouseCapacityChanged', (e) => {
        console.log('[echo] customer:warehouse:zones', e);
    });
    echo.channel('supplier:warehouse:zones').listen('WarehouseCapacityChanged', (e) => {
        console.log('[echo] supplier:warehouse:zones', e);
    });
});
</script>

<template>
    <div class="flex h-screen overflow-hidden bg-surface-page dark:bg-surface-page">

        <!-- Mobile overlay -->
        <div v-if="sidebarOpen" class="fixed inset-0 z-20 bg-black/50 lg:hidden" @click="sidebarOpen = false" />

        <!-- Sidebar: Rail + Panel -->
        <aside
            class="fixed lg:static inset-y-0 left-0 z-30 flex h-full transition-transform lg:translate-x-0"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        >
            <!-- Rail (icon nav) -->
            <div class="flex flex-col w-14 h-full bg-surface-base border-r border-border shrink-0">
                <!-- Logo -->
                <div class="flex items-center justify-center h-14 border-b border-border shrink-0">
                    <div class="w-8 h-8 rounded-lg bg-brand-solid flex items-center justify-center">
                        <span class="text-white text-xs font-bold">P</span>
                    </div>
                </div>

                <!-- Rail items -->
                <nav class="flex flex-col items-center gap-1 p-2 flex-1 overflow-y-auto">
                    <button
                        v-for="s in sections"
                        :key="s.id"
                        @click="setSection(s.id)"
                        class="nav-rail-item"
                        :class="{ 'active': activeSection === s.id }"
                        :title="s.label"
                    >
                        <component :is="s.icon" class="w-5 h-5" />
                    </button>
                </nav>

                <!-- Bottom: Settings + Avatar -->
                <div class="flex flex-col items-center gap-1 p-2 border-t border-border">
                    <Link :href="route('profile.edit')" class="nav-rail-item" title="Profile">
                        <User class="w-5 h-5" />
                    </Link>
                    <button @click="logout" class="nav-rail-item text-status-danger hover:bg-status-danger/10" title="Sign out">
                        <LogOut class="w-4 h-4" />
                    </button>
                </div>
            </div>

            <!-- Panel (sub-nav) -->
            <div
                v-if="activeItems.length > 0"
                class="flex flex-col w-52 h-full bg-surface-base border-r border-border overflow-y-auto"
            >
                <!-- Panel header -->
                <div class="flex items-center justify-between px-4 h-14 border-b border-border shrink-0">
                    <span class="text-sm font-semibold text-text-primary">
                        {{ sections.find(s => s.id === activeSection)?.label }}
                    </span>
                </div>

                <!-- Panel items -->
                <nav class="flex flex-col gap-0.5 p-2 flex-1">
                    <Link
                        v-for="item in activeItems"
                        :key="item.label"
                        :href="item.href"
                        class="nav-panel-item"
                    >
                        <ChevronRight class="w-3 h-3 text-text-tertiary" />
                        {{ item.label }}
                    </Link>
                </nav>
            </div>
        </aside>

        <!-- Main content area -->
        <div class="flex flex-col flex-1 min-w-0 overflow-hidden">

            <!-- Top bar -->
            <header class="flex items-center gap-3 h-14 px-4 bg-surface-base border-b border-border shrink-0">
                <!-- Mobile menu button -->
                <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden btn-ghost p-2 rounded-lg">
                    <Menu v-if="!sidebarOpen" class="w-5 h-5" />
                    <X v-else class="w-5 h-5" />
                </button>

                <!-- Search -->
                <div class="flex items-center gap-2 flex-1 max-w-sm">
                    <div class="relative flex-1">
                        <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-text-tertiary" />
                        <input
                            type="text"
                            placeholder="Search products, orders..."
                            class="input pl-9 py-1.5 text-sm h-8"
                        />
                    </div>
                </div>

                <div class="flex items-center gap-2 ml-auto">
                    <!-- Theme toggle -->
                    <ThemeToggle />

                    <!-- Notifications -->
                    <NotificationDropdown />

                    <!-- User -->
                    <div class="flex items-center gap-2 px-2 py-1.5 rounded-lg hover:bg-surface-overlay cursor-pointer transition-colors">
                        <div class="w-7 h-7 rounded-full bg-brand-soft flex items-center justify-center">
                            <span class="text-brand text-xs font-bold">
                                {{ (user.name ?? 'U').charAt(0).toUpperCase() }}
                            </span>
                        </div>
                        <div class="hidden sm:flex flex-col">
                            <span class="text-xs font-medium text-text-primary leading-none">{{ user.name }}</span>
                            <span class="text-[10px] text-text-tertiary leading-none mt-0.5">Customer</span>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page content -->
            <main class="flex-1 overflow-y-auto bg-surface-page p-6">
                <slot />
            </main>
        </div>
    </div>
</template>
