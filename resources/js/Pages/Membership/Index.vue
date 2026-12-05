<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { Star, Crown, TrendingUp, ShieldCheck, Truck, Percent, CreditCard } from 'lucide-vue-next';

const page = usePage();
const membership = computed(() => page.props.membership ?? {});
const benefits = computed(() => page.props.benefits ?? []);

const formatCurrency = (amount) => {
    return new Intl.NumberFormat('en-SA', { style: 'currency', currency: 'SAR' }).format(amount ?? 0);
};

const currentTier = computed(() => membership.value.current_tier ?? 'standard');
const nextTier = computed(() => membership.value.next_tier ?? null);
const currentSpend = computed(() => membership.value.current_spend ?? 0);
const nextThreshold = computed(() => membership.value.next_threshold ?? 0);
const progressPercent = computed(() => {
    if (!nextTier.value) return 100;
    return Math.min(100, Math.max(0, (currentSpend.value / nextThreshold.value) * 100));
});
const spendToNext = computed(() => Math.max(0, nextThreshold.value - currentSpend.value));

const tierConfig = {
    standard: { label: 'Standard', color: 'text-text-secondary', border: 'border-border', bg: 'bg-surface-overlay' },
    silver: { label: 'Silver', color: 'text-status-info', border: 'border-status-info/30', bg: 'bg-status-info/10' },
    gold: { label: 'Gold', color: 'text-status-warning', border: 'border-status-warning/30', bg: 'bg-status-warning/10' },
    platinum: { label: 'Platinum', color: 'text-status-info', border: 'border-status-info/30', bg: 'bg-status-info/10' },
};
</script>

<template>
    <Head title="Membership" />

    <AppLayout>
        <div class="mb-6">
            <h1 class="text-xl font-bold text-text-primary">Membership</h1>
            <p class="text-sm text-text-secondary mt-1">Your loyalty tier and benefits.</p>
        </div>

        <!-- Current tier badge -->
        <div class="card mb-6">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-base font-semibold text-text-primary mb-1">Current Tier</h2>
                    <span :class="tierConfig[currentTier.value].class ?? 'badge-neutral'"
                          class="badge text-xs font-medium uppercase tracking-wide mb-2 inline-block">
                        {{ tierConfig[currentTier.value].label }}
                    </span>
                    <p class="text-xs text-text-secondary">
                        Lifetime spend: {{ formatCurrency(currentSpend.value) }}
                    </p>
                </div>
                <div class="w-16 h-16 rounded-full border-4" :class="tierConfig[currentTier.value].border">
                    <div class="flex h-full w-full items-center justify-center rounded-full">
                        <Star class="w-8 h-8" :class="tierConfig[currentTier.value].color" />
                    </div>
                </div>
            </div>
        </div>

        <!-- Progress to next tier -->
        <div v-if="nextTier.value" class="card mb-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-base font-semibold text-text-primary mb-1">Progress to {{ tierConfig[nextTier.value].label }}</h2>
                    <p class="text-xs text-text-secondary">Spend {{ formatCurrency(spendToNext.value) }} more to upgrade</p>
                </div>
                <span class="text-sm font-medium text-text-primary">{{ progressPercent.toFixed(0) }}%</span>
            </div>
            <!-- SVG circular progress ring -->
            <div class="flex items-center justify-center mb-4">
                <svg class="w-32 h-32 transform -rotate-90">
                    <circle
                        cx="64" cy="64" r="56"
                        fill="none"
                        stroke="hsl(var(--border-subtle))"
                        stroke-width="8"
                    />
                    <circle
                        cx="64" cy="64" r="56"
                        fill="none"
                        stroke="hsl(var(--accent))"
                        stroke-width="8"
                        stroke-linecap="round"
                        :style="{ strokeDasharray: progressPercent.value + ' 100' }"
                        class="transition-all duration-700 ease-out"
                    />
                </svg>
            </div>
            <div class="w-full bg-surface-overlay rounded-full h-2 overflow-hidden mb-2">
                <div
                    class="bg-brand-solid h-full rounded-full transition-all duration-700 ease-out"
                    :style="{ width: progressPercent.value + '%' }"
                />
            </div>
            <p class="text-xs text-text-tertiary text-center">
                {{ formatCurrency(currentSpend.value) }} / {{ formatCurrency(nextThreshold.value) }} spent this year
            </p>
        </div>

        <div v-if="nextTier.value && progressPercent.value >= 100" class="card mb-6 border-status-success/20 bg-status-success/10">
            <div class="flex items-center gap-3">
                <Crown class="w-5 h-5 text-status-warning" />
                <div class="flex-1">
                    <h3 class="text-sm font-semibold text-text-primary mb-1">Ready to Upgrade!</h3>
                    <p class="text-xs text-text-secondary">You've reached the spend threshold for {{ tierConfig[nextTier.value].label }} tier.</p>
                </div>
            </div>
        </div>

        <!-- Benefits matrix -->
        <div class="card">
            <div class="section-header mb-4">
                <h2 class="section-title">Membership Benefits</h2>
            </div>
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th class="w-1/3">Benefit</th>
                            <th class="w-1/6">Standard</th>
                            <th class="w-1/6">Silver</th>
                            <th class="w-1/6">Gold</th>
                            <th class="w-1/6">Platinum</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="benefit in benefits" :key="benefit.id">
                            <td class="font-medium text-text-primary">{{ benefit.name }}</td>
                            <td v-for="tier in ['standard', 'silver', 'gold', 'platinum']" :key="tier" class="text-center text-sm">
                                <span
                                    :class="[
                                        'text-xs font-medium rounded-full px-2 py-1',
                                        benefit[tier] ? 'bg-status-success/10 text-status-success' : 'bg-surface-overlay text-text-tertiary',
                                    ]"
                                >
                                    {{ benefit[tier] ? '✓' : '✗' }}
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AppLayout>
</template>
