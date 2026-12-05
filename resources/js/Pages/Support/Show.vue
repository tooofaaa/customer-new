<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import {
    Mail, Send, Clock, CheckCircle, ChevronLeft, ArrowLeft, FileText, User
} from 'lucide-vue-next';

const page = usePage();
const ticket = computed(() => page.props.ticket ?? null);
const messages = computed(() => page.props.messages ?? []);

const replyForm = useForm({
    message: '',
});

const sendReply = () => {
    router.post(route('support.tickets.reply', { ticket: ticket.value.id }), {
        message: replyForm.message,
    }, {
        onSuccess: () => {
            replyForm.message = '';
            router.visit(route('support.show', ticket.value.id), { preserveState: true });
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
    <Head title="Ticket #{{ ticket.ticket_number }}" />

    <AppLayout>
        <nav class="mb-6 flex items-center gap-1 text-xs">
            <button @click="router.visit(route('support.index'))" class="flex items-center gap-2 text-text-tertiary hover:text-text-primary">
                <ArrowLeft class="w-3 h-3" />
                Back to Tickets
            </button>
            <span class="text-text-tertiary">/</span>
            <span class="text-text-secondary font-medium">Ticket {{ ticket.ticket_number }}</span>
        </nav>

        <div class="mb-6 card p-4">
            <div class="flex items-start gap-3">
                <div class="w-8 h-8 rounded-lg bg-brand-soft flex items-center justify-center shrink-0">
                    <User class="w-4 h-4 text-brand" />
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex justify-between mb-1">
                        <h2 class="text-base font-semibold text-text-primary">{{ ticket.subject }}</h2>
                        <span class="text-xs text-text-tertiary">#{ticket.ticket_number}</span>
                    </div>
                    <p class="text-xs text-text-secondary">{{ ticket.department }} · Created {{ ticket.created_at }}</p>
                    <span :class="statusBadge(ticket.status)" class="badge text-xs mt-2 inline-block">
                        {{ statusLabel(ticket.status) }}
                    </span>
                </div>
            </div>
        </div>

        <div class="flex flex-col h-[600px]">
            <div class="card flex-1 flex flex-col">
                <div class="p-4 border-b border-border">
                    <h2 class="text-base font-semibold text-text-primary">Conversation</h2>
                </div>
                <div class="flex-1 overflow-y-auto p-4 space-y-4">
                    <div v-for="msg in messages" :key="msg.id"
                         class="max-w-[80%] rounded-lg p-3"
                         :class="msg.is_customer ? 'ml-auto bg-brand-solid text-white' : 'mr-auto bg-surface-overlay text-text-primary border border-border'">
                        <div class="flex justify-between mb-1">
                            <span class="text-[10px] font-semibold uppercase tracking-wide"
                                  :class="msg.is_customer ? 'text-brand-soft' : 'text-text-tertiary'">
                                {{ msg.is_customer ? 'You' : 'Support Agent' }}
                            </span>
                            <span class="text-[10px] text-text-tertiary">{{ msg.created_at }}</span>
                        </div>
                        <p class="text-sm">{{ msg.message }}</p>
                    </div>
                    <div v-if="messages.length === 0" class="text-center py-10">
                        <FileText class="w-8 h-8 text-text-tertiary mx-auto mb-2" />
                        <p class="text-sm text-text-secondary">No messages yet. Start the conversation below.</p>
                    </div>
                </div>
                <div class="p-4 border-t border-border">
                    <form @submit.prevent="sendReply" class="flex gap-2">
                        <textarea
                            v-model="replyForm.message"
                            rows="2"
                            placeholder="Type your reply..."
                            class="flex-1 input"
                            :class="{ 'border-status-danger ring-status-danger/20 ring-1': replyForm.errors.message }"
                        ></textarea>
                        <button type="submit" :disabled="replyForm.processing || !replyForm.message" class="btn-primary px-4 py-2 whitespace-nowrap">
                            <Send class="w-4 h-4" />
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
