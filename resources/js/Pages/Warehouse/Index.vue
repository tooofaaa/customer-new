<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import {
    Warehouse, Truck, Calendar, Clock, CheckCircle, MapPin, Package, User, Plus, Filter
} from 'lucide-vue-next';

const page = usePage();
const zones = computed(() => page.props.zones ?? []);
const bookings = computed(() => page.props.bookings ?? []);

const formatCurrency = (amount) => {
    return new Intl.NumberFormat('en-SA', { style: 'currency', currency: 'SAR' }).format(amount ?? 0);
};

const selectedZone = ref(null);
const bookingForm = useForm({
    zone_id: '',
    size_sqm: '',
    date: '',
    requirements: '',
});

const zoneAvailability = (zone) => {
    const pct = zone.available_capacity ?? 0;
    return pct > 50 ? 'badge-success' : pct > 20 ? 'badge-warning' : 'badge-danger';
};

const zoneLabel = (zone) => {
    const pct = zone.available_capacity ?? 0;
    return pct > 50 ? 'Available' : pct > 20 ? 'Limited' : 'Full';
};

const selectZone = (zone) => {
    selectedZone.value = zone;
    bookingForm.zone_id = zone.id;
};

const createBooking = () => {
    router.post(route('warehouse.bookings.store'), {
        zone_id: bookingForm.zone_id,
        size_sqm: bookingForm.size_sqm,
        date: bookingForm.date,
        requirements: bookingForm.requirements,
    }, {
        onSuccess: () => {
            router.visit(route('warehouse.index'), { preserveState: true });
        },
    });
};
</script>

<template>
    <Head title="Warehouse Booking" />

    <AppLayout>
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold text-text-primary">Warehouse Space</h1>
                <p class="text-sm text-text-secondary mt-1">Book storage space across Saudi Arabia.</p>
            </div>
            <button @click="selectedZone = null" v-if="selectedZone" class="btn-ghost text-xs px-2 py-1 rounded-md">Clear selection</button>
        </div>

        <!-- Zone selection -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
            <div
                v-for="zone in zones"
                :key="zone.id"
                class="card cursor-pointer group"
                @click="selectZone(zone)"
                :class="{
                    'border-brand ring-1 ring-brand': selectedZone?.id === zone.id,
                    'hover:border-brand/50': selectedZone?.id !== zone.id,
                }"
            >
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-2">
                        <Warehouse class="w-5 h-5 text-text-tertiary" />
                        <h3 class="text-base font-semibold text-text-primary">{{ zone.name }}</h3>
                    </div>
                    <span :class="zoneAvailability(zone)" class="badge text-xs">
                        {{ zoneLabel(zone) }}
                    </span>
                </div>
                <p class="text-xs text-text-secondary mb-3">{{ zone.city }}, {{ zone.region }}</p>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-text-tertiary">Capacity</span>
                        <span class="text-text-primary">{{ zone.total_capacity }} sqm</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-text-tertiary">Available</span>
                        <span class="text-text-primary">{{ zone.available_capacity }}%</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-text-tertiary">Rate</span>
                        <span class="text-text-primary">{{ formatCurrency(zone.rate_per_sqm) }} / sqm</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Booking form -->
        <div v-if="selectedZone" class="card max-w-lg">
            <div class="section-header mb-5 flex items-center justify-between">
                <h2 class="section-title">Book {{ selectedZone.name }}</h2>
                <button @click="selectedZone = null" class="text-xs text-text-secondary underline">Change zone</button>
            </div>
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-medium text-text-secondary mb-1.5">Space Size (sqm)</label>
                    <input
                        v-model="bookingForm.size_sqm"
                        type="number"
                        min="1"
                        placeholder="e.g. 10"
                        class="input"
                        :class="{ 'border-status-danger ring-status-danger/20 ring-1': bookingForm.errors.size_sqm }"
                        required
                    />
                    <p v-if="bookingForm.errors.size_sqm" class="mt-1 text-xs text-status-danger">{{ bookingForm.errors.size_sqm }}</p>
                    <p class="text-[10px] text-text-tertiary mt-1">Estimated: {{ formatCurrency(parseFloat(bookingForm.size_sqm || 0) * (selectedZone.rate_per_sqm || 0)) }} / month</p>
                </div>
                <div>
                    <label class="block text-xs font-medium text-text-secondary mb-1.5">Start Date</label>
                    <input
                        v-model="bookingForm.date"
                        type="date"
                        class="input"
                        :class="{ 'border-status-danger ring-status-danger/20 ring-1': bookingForm.errors.date }"
                        required
                    />
                    <p v-if="bookingForm.errors.date" class="mt-1 text-xs text-status-danger">{{ bookingForm.errors.date }}</p>
                </div>
                <div>
                    <label class="block text-xs font-medium text-text-secondary mb-1.5">Special Requirements</label>
                    <textarea
                        v-model="bookingForm.requirements"
                        rows="3"
                        placeholder="Temperature control, loading dock access, etc."
                        class="input"
                        :class="{ 'border-status-danger ring-status-danger/20 ring-1': bookingForm.errors.requirements }"
                    ></textarea>
                    <p v-if="bookingForm.errors.requirements" class="mt-1 text-xs text-status-danger">{{ bookingForm.errors.requirements }}</p>
                </div>
            </div>
            <div class="pt-5 border-t border-border flex gap-3">
                <button @click="selectedZone = null" class="btn-secondary flex-1">Cancel</button>
                <button @click="createBooking" :disabled="bookingForm.processing || !bookingForm.size_sqm || !bookingForm.date" class="btn-primary flex-1">
                    Confirm Booking
                </button>
            </div>
        </div>

        <!-- My bookings -->
        <div class="card mt-6">
            <div class="section-header mb-4 flex items-center justify-between">
                <h2 class="section-title">My Bookings</h2>
                <button class="btn-ghost text-xs px-2 py-1 rounded-md flex items-center gap-1">
                    <Plus class="w-3 h-3" />
                    New Booking
                </button>
            </div>
            <div v-if="bookings.length" class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th class="w-1/3">Zone</th>
                            <th class="text-center w-1/6">Size</th>
                            <th class="w-1/5">Date</th>
                            <th class="w-1/4">Status</th>
                            <th class="text-right w-1/6">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="booking in bookings" :key="booking.id">
                            <td class="font-medium text-text-primary">{{ booking.zone_name }}</td>
                            <td class="text-center text-sm text-text-secondary">{{ booking.size_sqm }} sqm</td>
                            <td class="text-text-secondary">{{ booking.start_date }}</td>
                            <td>
                                <span :class="badgeClass(booking.status)" class="badge text-xs">
                                    {{ booking.status.charAt(0).toUpperCase() + booking.status.slice(1) }}
                                </span>
                            </td>
                            <td class="text-right font-medium text-text-primary">{{ formatCurrency(booking.total) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div v-else class="flex flex-col items-center justify-center py-10 text-center">
                <Package class="w-8 h-8 text-text-tertiary mb-2" />
                <p class="text-sm text-text-secondary">No bookings yet.</p>
            </div>
        </div>
    </AppLayout>
</template>

<script>
export default {
    methods: {
        badgeClass(status) {
            const map = {
                pending: 'badge-warning',
                approved: 'badge-success',
                active: 'badge-success',
                cancelled: 'badge-danger',
                completed: 'badge-success',
            };
            return map[status] ?? 'badge-neutral';
        },
    },
};
</script>
