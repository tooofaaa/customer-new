<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import {
    Building2, User, Phone, FileText, CheckCircle, ChevronRight, ArrowLeft, ArrowRight, Upload, Mail, Globe
} from 'lucide-vue-next';

const props = defineProps({
    supplier: Object,
    verificationStatus: String,
});

const steps = [
    { id: 'company', label: 'Company Details' },
    { id: 'contact', label: 'Contact Information' },
    { id: 'documents', label: 'Documents' },
    { id: 'review', label: 'Review & Submit' },
];

const currentStep = ref(0);

const form = useForm({
    // Step 1: Company
    company_name: props.supplier?.company_name ?? '',
    commercial_registration: props.supplier?.commercial_registration ?? '',
    vat_number: props.supplier?.vat_number ?? '',
    address: props.supplier?.address ?? '',
    // Step 2: Contact
    contact_name: props.supplier?.contact_name ?? '',
    contact_phone: props.supplier?.contact_phone ?? '',
    website: props.supplier?.website ?? '',
    // Step 3: Documents (file references handled via keys)
    cr_certificate: null,
    vat_certificate: null,
    signatory_document: null,
});

const current = computed(() => steps[currentStep.value]);
const isLastStep = computed(() => currentStep.value === steps.length - 1);
const isFirstStep = computed(() => currentStep.value === 0);

function nextStep() {
    if (!isLastStep.value) currentStep.value += 1;
}

function prevStep() {
    if (!isFirstStep.value) currentStep.value -= 1;
}

function goToStep(index) {
    currentStep.value = index;
}

const stepProgress = computed(() => ((currentStep.value) / (steps.length - 1)) * 100);

const submit = () => {
    form.post(route('onboarding.submit'), {
        onSuccess: () => {
            router.visit(route('dashboard'), { preserveState: true });
        },
        onError: () => {
            // Inertia will show validation errors
        },
    });
};

const stepValid = computed(() => {
    switch (currentStep.value) {
        case 0:
            return !!form.company_name && !!form.commercial_registration && !!form.address;
        case 1:
            return !!form.contact_name && !!form.contact_phone;
        case 2:
            return !!form.cr_certificate && !!form.vat_certificate && !!form.signatory_document;
        case 3:
            return true;
        default:
            return false;
    }
});
</script>

<template>
    <Head title="Onboarding — Supplier Verification" />

    <AppLayout>
        <div class="mb-6">
            <h1 class="text-xl font-bold text-text-primary">Supplier Onboarding</h1>
            <p class="text-sm text-text-secondary mt-1">
                Complete your business profile to get verified and access wholesale pricing.
            </p>
        </div>

        <!-- Progress indicator -->
        <div class="mb-6">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-medium text-text-secondary">
                    Step {{ currentStep.value + 1 }} of {{ steps.length }}
                </span>
                <span class="text-xs font-medium text-text-secondary">
                    {{ current.label }}
                </span>
            </div>
            <div class="w-full bg-surface-overlay rounded-full h-1.5 overflow-hidden">
                <div
                    class="bg-brand-solid h-full rounded-full transition-all duration-300"
                    :style="{ width: stepProgress + '%' }"
                />
            </div>
        </div>

        <div class="card max-w-2xl mx-auto">
            <!-- Step content -->
            <div v-if="currentStep.value === 0" class="p-6">
                <div class="section-header mb-6">
                    <h2 class="section-title">Company Details</h2>
                </div>
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-medium text-text-secondary mb-1.5">Company Name</label>
                        <input
                            v-model="form.company_name"
                            type="text"
                            placeholder="e.g. Al-Rahim Trading Co."
                            class="input"
                            :class="{ 'border-status-danger ring-status-danger/20 ring-1': form.errors.company_name }"
                            required
                        />
                        <p v-if="form.errors.company_name" class="mt-1 text-xs text-status-danger">{{ form.errors.company_name }}</p>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-text-secondary mb-1.5">Commercial Registration (CR)</label>
                        <input
                            v-model="form.commercial_registration"
                            type="text"
                            placeholder="e.g. 1234567890"
                            class="input"
                            :class="{ 'border-status-danger ring-status-danger/20 ring-1': form.errors.commercial_registration }"
                            required
                        />
                        <p v-if="form.errors.commercial_registration" class="mt-1 text-xs text-status-danger">{{ form.errors.commercial_registration }}</p>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-text-secondary mb-1.5">VAT Number</label>
                        <input
                            v-model="form.vat_number"
                            type="text"
                            placeholder="e.g. 300000000000003"
                            class="input"
                            :class="{ 'border-status-danger ring-status-danger/20 ring-1': form.errors.vat_number }"
                        />
                        <p v-if="form.errors.vat_number" class="mt-1 text-xs text-status-danger">{{ form.errors.vat_number }}</p>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-text-secondary mb-1.5">Business Address</label>
                        <textarea
                            v-model="form.address"
                            rows="3"
                            placeholder="Street, City, Postal Code"
                            class="input"
                            :class="{ 'border-status-danger ring-status-danger/20 ring-1': form.errors.address }"
                            required
                        ></textarea>
                        <p v-if="form.errors.address" class="mt-1 text-xs text-status-danger">{{ form.errors.address }}</p>
                    </div>
                </div>
            </div>

            <div v-else-if="currentStep.value === 1" class="p-6">
                <div class="section-header mb-6">
                    <h2 class="section-title">Contact Information</h2>
                </div>
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-medium text-text-secondary mb-1.5">Contact Person</label>
                        <input
                            v-model="form.contact_name"
                            type="text"
                            placeholder="e.g. Ahmed Al-Sayed"
                            class="input"
                            :class="{ 'border-status-danger ring-status-danger/20 ring-1': form.errors.contact_name }"
                            required
                        />
                        <p v-if="form.errors.contact_name" class="mt-1 text-xs text-status-danger">{{ form.errors.contact_name }}</p>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-text-secondary mb-1.5">Phone</label>
                            <div class="relative">
                                <Phone class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-text-tertiary" />
                                <input
                                    v-model="form.contact_phone"
                                    type="tel"
                                    placeholder="+966 50 123 4567"
                                    class="input pl-9"
                                    :class="{ 'border-status-danger ring-status-danger/20 ring-1': form.errors.contact_phone }"
                                    required
                                />
                            </div>
                            <p v-if="form.errors.contact_phone" class="mt-1 text-xs text-status-danger">{{ form.errors.contact_phone }}</p>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-text-secondary mb-1.5">Website</label>
                            <div class="relative">
                                <Globe class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-text-tertiary" />
                                <input
                                    v-model="form.website"
                                    type="url"
                                    placeholder="https://company.com"
                                    class="input pl-9"
                                    :class="{ 'border-status-danger ring-status-danger/20 ring-1': form.errors.website }"
                                />
                            </div>
                            <p v-if="form.errors.website" class="mt-1 text-xs text-status-danger">{{ form.errors.website }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div v-else-if="currentStep.value === 2" class="p-6">
                <div class="section-header mb-6">
                    <h2 class="section-title">Documents</h2>
                    <p class="text-sm text-text-secondary mb-4">
                        Upload the required documents for verification. All files must be clear and legible.
                    </p>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div v-for="(doc, key) in [
                        { key: 'cr_certificate', label: 'CR Certificate', icon: Building2 },
                        { key: 'vat_certificate', label: 'VAT Certificate', icon: FileText },
                        { key: 'signatory_document', label: 'Signatory ID', icon: User },
                    ]" :key="doc.key" class="flex flex-col items-center gap-2 p-4 rounded-xl border border-border bg-surface-overlay hover:border-brand/50 transition-colors cursor-pointer">
                        <component :is="doc.icon" class="w-6 h-6 text-text-secondary" />
                        <span class="text-xs font-medium text-text-secondary">{{ doc.label }}</span>
                        <input
                            type="file"
                            accept=".pdf,.jpg,.jpeg,.png"
                            class="hidden"
                            @change="(e) => {
                                const file = e.target.files[0];
                                if (file) {
                                    form[doc.key] = file;
                                    const reader = new FileReader();
                                    reader.onload = () => { form.setData(doc.key, file.name); };
                                    reader.readAsDataURL(file);
                                }
                            }"
                        />
                        <div v-if="form[doc.key]" class="flex items-center gap-1 text-xs text-status-success">
                            <CheckCircle class="w-3 h-3" />
                            <span class="truncate max-w-[140px]">{{ form[doc.key]?.name ?? 'Uploaded' }}</span>
                        </div>
                        <div v-else class="text-[10px] text-text-tertiary">Tap to upload</div>
                    </div>
                </div>
            </div>

            <div v-else-if="currentStep.value === 3" class="p-6">
                <div class="section-header mb-6">
                    <h2 class="section-title">Review & Submit</h2>
                </div>
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-text-secondary mb-1">Company Name</label>
                            <p class="text-sm text-text-primary">{{ form.company_name || '—' }}</p>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-text-secondary mb-1">CR Number</label>
                            <p class="text-sm text-text-primary">{{ form.commercial_registration || '—' }}</p>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-text-secondary mb-1">VAT Number</label>
                            <p class="text-sm text-text-primary">{{ form.vat_number || '—' }}</p>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-text-secondary mb-1">Contact Person</label>
                            <p class="text-sm text-text-primary">{{ form.contact_name || '—' }}</p>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-text-secondary mb-1">Phone</label>
                            <p class="text-sm text-text-primary">{{ form.contact_phone || '—' }}</p>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-text-secondary mb-1">Website</label>
                            <p class="text-sm text-text-primary">{{ form.website || '—' }}</p>
                        </div>
                        <div class="col-span-2">
                            <label class="block text-xs font-medium text-text-secondary mb-1">Address</label>
                            <p class="text-sm text-text-primary">{{ form.address || '—' }}</p>
                        </div>
                        <div class="col-span-2">
                            <label class="block text-xs font-medium text-text-secondary mb-1">Documents</label>
                            <div class="flex gap-2">
                                <span v-for="doc in ['cr_certificate', 'vat_certificate', 'signatory_document']" :key="doc"
                                      class="inline-flex items-center gap-1 px-2 py-1 text-xs rounded border border-border bg-surface-base">
                                    <CheckCircle class="w-3 h-3 text-status-success" />
                                    <span class="text-text-secondary">{{ form[doc]?.name || 'Pending' }}</span>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <div class="max-w-2xl mx-auto mt-8 flex justify-between items-center">
            <button
                v-if="!isFirstStep"
                @click="prevStep"
                :disabled="form.processing"
                class="btn-secondary flex items-center gap-2"
            >
                <ArrowLeft class="w-4 h-4" /> Back
            </button>

            <div class="flex gap-3">
                <button
                    v-if="!isLastStep"
                    @click="nextStep"
                    :disabled="!stepValid || form.processing"
                    class="btn-primary flex items-center gap-2"
                >
                    Next <ArrowRight class="w-4 h-4" />
                </button>
                <button
                    v-else
                    @click="submit"
                    :disabled="form.processing"
                    class="btn-primary flex items-center gap-2"
                >
                    <span v-if="!form.processing">Submit Application</span>
                    <span v-else class="flex items-center gap-2">
                        <svg class="animate-spin w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                        Submitting...
                    </span>
                </button>
            </div>
        </div>
    </AppLayout>
</template>
