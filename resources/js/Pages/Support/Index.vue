<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import { HelpCircle, Plus, Mail } from 'lucide-vue-next';

const props = defineProps({
    tickets: Array,
});

const newTicketForm = useForm({
    subject: '',
    department: 'general',
    message: '',
});

const departments = [
    { value: 'general', label: 'General Inquiry' },
    { value: 'billing', label: 'Billing & Payments' },
    { value: 'orders', label: 'Orders & Delivery' },
    { value: 'technical', label: 'Technical Support' },
];

const createTicket = () => {
    router.post(route('support.tickets.store'), {
        subject: newTicketForm.subject,
        department: newTicketForm.department,
        message: newTicketForm.message,
    }, {
        onSuccess: () => {
            router.visit(route('support.index'), { preserveState: true });
        },
    });
};

const statusBadge = (status) => {
    const map = {
        open: 'badge-info',
        pending: 'badge-warning',
        resolved: 'badge-success',
        closed: 'badge-neutral',
    };
    return map[status] ?? 'badge-neutral';
};

const statusLabel = (status) => {
    const map = {
        open: 'Open',
        pending: 'Pending',
        resolved: 'Resolved',
        closed: 'Closed',
    };
    return map[status] ?? status;
};
</script>

<template>
    <Head title="Support" />

    <AppLayout>
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold text-text-primary">Support</h1>
                <p class="text-sm text-text-secondary mt-1">Get help from our support team.</p>
            </div>
            <button @click="showNewTicket = true" class="btn-primary px-6 py-2 flex items-center gap-2">
                <Plus class="w-4 h-4" />
                New Ticket
            </button>
        </div>

        <div v-if="showNewTicket" class="card mb-6">
            <div class="section-header mb-4">
                <h2 class="section-title">Create New Ticket</h2>
                <button @click="showNewTicket = false" class="text-xs text-text-secondary underline">Cancel</button>
            </div>
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-medium text-text-secondary mb-1.5">Subject</label>
                    <input
                        v-model="newTicketForm.subject"
                        type="text"
                        placeholder="e.g. Issue with my order"
                        class="input"
                        :class="{ 'border-status-danger ring-status-danger/20 ring-1': newTicketForm.errors.subject }"
                        required
                    />
                    <p v-if="newTicketForm.errors.subject" class="mt-1 text-xs text-status-danger">{{ newTicketForm.errors.subject }}</p>
                </div>
                <div>
                    <label class="block text-xs font-medium text-text-secondary mb-1.5">Department</label>
                    <select v-model="newTicketForm.department" class="input text-sm">
                        <option v-for="dept in departments" :key="dept.value" :value="dept.value">{{ dept.label }}</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-text-secondary mb-1.5">Message</label>
                    <textarea
                        v-model="newTicketForm.message"
                        rows="5"
                        placeholder="Describe your issue in detail..."
                        class="input"
                        :class="{ 'border-status-danger ring-status-danger/20 ring-1': newTicketForm.errors.message }"
                        required
                    ></textarea>
                    <p v-if="newTicketForm.errors.message" class="mt-1 text-xs text-status-danger">{{ newTicketForm.errors.message }}</p>
                </div>
                <button @click="createTicket" :disabled="newTicketForm.processing" class="btn-primary w-full py-2">
                    Submit Ticket
                </button>
            </div>
        </div>

        <div class="card">
            <div v-if="props.tickets && props.tickets.length" class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th class="w-1/4">Ticket #</th>
                            <th class="w-1/3">Subject</th>
                            <th class="w-1/6">Department</th>
                            <th class="w-1/6">Status</th>
                            <th class="w-1/6">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="t in props.tickets" :key="t.id" class="cursor-pointer hover:bg-surface-overlay transition-colors"
                            @click="router.visit(route('support.show', t.id))">
                            <td class="font-medium text-text-primary font-mono text-sm">{{ t.ticket_number }}</td>
                            <td class="text-sm text-text-secondary truncate max-w-xs">{{ t.subject }}</td>
                            <td class="text-sm text-text-secondary">{{ t.department }}</td>
                            <td>
                                <span :class="statusBadge(t.status)" class="badge text-xs">
                                    {{ statusLabel(t.status) }}
                                </span>
                            </td>
                            <td class="text-text-tertiary">{{ t.created_at }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div v-else class="flex flex-col items-center justify-center py-10 text-center">
                <HelpCircle class="w-8 h-8 text-text-tertiary mb-2" />
                <p class="text-sm text-text-secondary">No support tickets yet.</p>
                <Mail class="w-4 h-4 text-text-tertiary mt-3" />
            </div>
        </div>
    </AppLayout>
</template>

<script>
export default {
    data() {
        return {
            showNewTicket: false,
        };
    },
};
</script>
