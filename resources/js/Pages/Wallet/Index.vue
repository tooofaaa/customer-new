<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import {
    Wallet, CreditCard, ArrowRight, TrendingUp, Clock, FileText, Save, Landmark
} from 'lucide-vue-next';

const page = usePage();
const wallet = computed(() => page.props.wallet ?? {});
const transactions = computed(() => { const p = page.props.transactions; if(!p) return []; return Array.isArray(p) ? p : (p.data ?? []); });

const formatCurrency = (amount) => {
    return new Intl.NumberFormat('en-SA', { style: 'currency', currency: 'SAR' }).format(amount ?? 0);
};

const availableBalance = computed(() => wallet.value.available_balance ?? 0);
const pendingBalance = computed(() => wallet.value.pending_balance ?? 0);

const topUpForm = useForm({
    amount: '',
    payment_method: 'mada',
});

const withdrawForm = useForm({
    amount: '',
    bank_account: '',
});

const topUp = () => {
    router.post(route('wallet.top-up'), { amount: topUpForm.amount, payment_method: topUpForm.payment_method }, {
        onSuccess: () => {
            topUpForm.amount = '';
            router.visit(route('wallet.index'), { preserveState: true });
        },
    });
};

const withdraw = () => {
    router.post(route('wallet.withdraw'), { amount: withdrawForm.amount, bank_account: withdrawForm.bank_account }, {
        onSuccess: () => {
            withdrawForm.amount = '';
            withdrawForm.bank_account = '';
            router.visit(route('wallet.index'), { preserveState: true });
        },
    });
};

const transactionTypeLabel = (type) => {
    const map = {
        top_up: 'Top Up',
        order_payment: 'Order Payment',
        refund: 'Refund',
        withdrawal: 'Withdrawal',
        membership_fee: 'Membership Fee',
    };
    return map[type] ?? type;
};

const transactionTypeClass = (type) => {
    const map = {
        top_up: 'badge-success',
        refund: 'badge-success',
        order_payment: 'badge-info',
        withdrawal: 'badge-warning',
        membership_fee: 'badge-neutral',
    };
    return map[type] ?? 'badge-neutral';
};
</script>

<template>
    <Head title="My Wallet" />

    <AppLayout>
        <div class="mb-6">
            <h1 class="text-xl font-bold text-text-primary">My Wallet</h1>
            <p class="text-sm text-text-secondary mt-1">Manage your wallet balance and transactions.</p>
        </div>

        <!-- Balance cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
            <div class="stat-card">
                <div class="flex items-center justify-between mb-3">
                    <span class="stat-label">Available Balance</span>
                    <Wallet class="w-4 h-4 text-status-success" />
                </div>
                <div class="stat-value">{{ formatCurrency(availableBalance.value) }}</div>
                <div class="stat-delta mt-1 text-status-success">Ready to use</div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between mb-3">
                    <span class="stat-label">Pending Balance</span>
                    <Clock class="w-4 h-4 text-status-warning" />
                </div>
                <div class="stat-value">{{ formatCurrency(pendingBalance.value) }}</div>
                <div class="stat-delta mt-1 text-status-warning">Processing orders</div>
            </div>
        </div>

        <!-- Actions -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
            <div class="card p-5">
                <h3 class="text-sm font-semibold text-text-primary mb-3">Top Up Wallet</h3>
                <p class="text-xs text-text-secondary mb-4">Add funds to your wallet for faster checkout.</p>
                <div class="space-y-3">
                    <div>
                        <label class="block text-xs font-medium text-text-secondary mb-1.5">Amount (SAR)</label>
                        <input
                            v-model="topUpForm.amount"
                            type="number"
                            placeholder="100"
                            class="input"
                            :class="{ 'border-status-danger ring-status-danger/20 ring-1': topUpForm.errors.amount }"
                        />
                        <p v-if="topUpForm.errors.amount" class="mt-1 text-xs text-status-danger">{{ topUpForm.errors.amount }}</p>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-text-secondary mb-1.5">Payment Method</label>
                        <select v-model="topUpForm.payment_method" class="input text-sm">
                            <option value="mada">Mada / Credit Card</option>
                            <option value="stc_pay">STC Pay</option>
                            <option value="bank_transfer">Bank Transfer</option>
                        </select>
                    </div>
                    <button @click="topUp" :disabled="topUpForm.processing || !topUpForm.amount" class="btn-primary w-full py-2 flex items-center justify-center gap-2">
                        <ArrowRight class="w-4 h-4" />
                        <span>Top Up {{ formatCurrency(topUpForm.amount || 0) }}</span>
                    </button>
                </div>
            </div>

            <div class="card p-5">
                <h3 class="text-sm font-semibold text-text-primary mb-3">Withdraw Funds</h3>
                <p class="text-xs text-text-secondary mb-4">Withdraw available balance to your bank account.</p>
                <div class="space-y-3">
                    <div>
                        <label class="block text-xs font-medium text-text-secondary mb-1.5">Amount (SAR)</label>
                        <input
                            v-model="withdrawForm.amount"
                            type="number"
                            placeholder="50"
                            class="input"
                            :class="{ 'border-status-danger ring-status-danger/20 ring-1': withdrawForm.errors.amount }"
                        />
                        <p v-if="withdrawForm.errors.amount" class="mt-1 text-xs text-status-danger">{{ withdrawForm.errors.amount }}</p>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-text-secondary mb-1.5">Bank Account (IBAN)</label>
                        <input
                            v-model="withdrawForm.bank_account"
                            type="text"
                            placeholder="SA00 0000 0000 0000 0000 0000"
                            class="input"
                            :class="{ 'border-status-danger ring-status-danger/20 ring-1': withdrawForm.errors.bank_account }"
                        />
                        <p v-if="withdrawForm.errors.bank_account" class="mt-1 text-xs text-status-danger">{{ withdrawForm.errors.bank_account }}</p>
                    </div>
                    <button @click="withdraw" :disabled="withdrawForm.processing || !withdrawForm.amount || !withdrawForm.bank_account" class="btn-secondary w-full py-2">
                        Request Withdrawal
                    </button>
                    <p class="text-[10px] text-text-tertiary mt-2">Withdrawals processed within 1-3 business days.</p>
                </div>
            </div>
        </div>

        <!-- Top-up instructions -->
        <div class="card mb-6">
            <div class="section-header mb-4">
                <h2 class="section-title">How to Top Up</h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div v-for="step in [
                    { icon: CreditCard, title: 'Add Funds', desc: 'Choose amount and payment method.' },
                    { icon: TrendingUp, title: 'Confirm Payment', desc: 'Complete the secure payment.' },
                    { icon: FileText, title: 'Balance Updated', desc: 'Funds available instantly.' },
                ]" :key="step.title" class="p-4 rounded-xl bg-surface-overlay border border-border">
                    <div class="w-8 h-8 rounded-lg bg-surface-sunken flex items-center justify-center mb-3">
                        <component :is="step.icon" class="w-4 h-4 text-text-secondary" />
                    </div>
                    <h4 class="text-sm font-medium text-text-primary mb-1">{{ step.title }}</h4>
                    <p class="text-xs text-text-secondary">{{ step.desc }}</p>
                </div>
            </div>
        </div>

        <!-- Transaction history -->
        <div class="card">
            <div class="section-header mb-4">
                <h2 class="section-title">Transaction History</h2>
            </div>
            <div v-if="transactions.length" class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th class="w-1/3">Description</th>
                            <th class="text-right w-1/5">Amount</th>
                            <th class="w-1/4">Type</th>
                            <th class="w-1/4">Date</th>
                            <th class="w-1/6">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="tx in transactions" :key="tx.id">
                            <td class="font-medium text-text-primary">{{ transactionTypeLabel(tx.type) }}</td>
                            <td class="text-right font-medium text-text-primary"
                                :class="tx.type === 'withdrawal' || tx.type === 'order_payment' ? 'text-status-danger' : 'text-status-success'">
                                {{ (tx.type === 'withdrawal' || tx.type === 'order_payment') ? '-' : '+' }}{{ formatCurrency(tx.amount) }}
                            </td>
                            <td>
                                <span :class="transactionTypeClass(tx.type)" class="badge text-xs">
                                    {{ transactionTypeLabel(tx.type) }}
                                </span>
                            </td>
                            <td class="text-text-tertiary">{{ tx.created_at }}</td>
                            <td>
                                <span class="badge badge-success text-xs">Completed</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div v-else class="flex flex-col items-center justify-center py-10 text-center">
                <FileText class="w-8 h-8 text-text-tertiary mb-2" />
                <p class="text-sm text-text-secondary">No transactions yet.</p>
            </div>
        </div>
    </AppLayout>
</template>
