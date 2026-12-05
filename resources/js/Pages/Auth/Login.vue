<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Eye, EyeOff, Mail, Lock, ArrowRight } from 'lucide-vue-next';
import { ref } from 'vue';

defineProps({
    canResetPassword: Boolean,
    status: String,
});

const showPassword = ref(false);

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <Head title="Sign in — Customer Portal" />

    <div class="min-h-screen flex bg-surface-page">
        <!-- Left: branding -->
        <div class="hidden lg:flex flex-col justify-between w-96 bg-surface-base border-r border-border p-10 shrink-0">
            <div>
                <div class="flex items-center gap-3 mb-12">
                    <div class="w-9 h-9 rounded-xl bg-brand-solid flex items-center justify-center">
                        <span class="text-white font-bold text-sm">P</span>
                    </div>
                    <span class="font-semibold text-text-primary">Product &amp; service</span>
                </div>

                <h1 class="text-2xl font-bold text-text-primary mb-3">Customer Portal</h1>
                <p class="text-sm text-text-secondary leading-relaxed">
                    Browse thousands of verified suppliers, manage your orders, and grow your business.
                </p>
            </div>

            <!-- Feature list -->
            <div class="space-y-4">
                <div v-for="feature in [
                    { icon: '🛒', text: 'Order from multiple suppliers in one checkout' },
                    { icon: '💳', text: 'Membership tiers with up to 18% discount' },
                    { icon: '📦', text: 'Real-time order tracking and fulfillment' },
                    { icon: '🏭', text: 'Warehouse space booking across Saudi Arabia' },
                ]" :key="feature.text" class="flex items-center gap-3">
                    <span class="text-lg">{{ feature.icon }}</span>
                    <span class="text-sm text-text-secondary">{{ feature.text }}</span>
                </div>
            </div>

            <p class="text-xs text-text-tertiary">
                © {{ new Date().getFullYear() }} Product &amp; service — Jupi Solutions
            </p>
        </div>

        <!-- Right: form -->
        <div class="flex flex-1 items-center justify-center p-6">
            <div class="w-full max-w-sm">
                <!-- Mobile logo -->
                <div class="flex items-center gap-2 mb-8 lg:hidden">
                    <div class="w-8 h-8 rounded-lg bg-brand-solid flex items-center justify-center">
                        <span class="text-white font-bold text-xs">P</span>
                    </div>
                    <span class="font-semibold text-text-primary">Customer Portal</span>
                </div>

                <h2 class="text-xl font-bold text-text-primary mb-1">Sign in</h2>
                <p class="text-sm text-text-secondary mb-6">Welcome back! Enter your credentials to continue.</p>

                <div v-if="status" class="mb-4 text-sm text-status-success bg-status-success/10 border border-status-success/20 rounded-lg px-4 py-3">
                    {{ status }}
                </div>

                <form @submit.prevent="submit" class="space-y-4">
                    <!-- Email -->
                    <div>
                        <label class="block text-xs font-medium text-text-secondary mb-1.5">Email address</label>
                        <div class="relative">
                            <Mail class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-text-tertiary" />
                            <input
                                v-model="form.email"
                                type="email"
                                autocomplete="email"
                                placeholder="you@company.com"
                                class="input pl-9"
                                :class="{ 'border-status-danger ring-status-danger/20 ring-1': form.errors.email }"
                                required
                                autofocus
                            />
                        </div>
                        <p v-if="form.errors.email" class="mt-1 text-xs text-status-danger">{{ form.errors.email }}</p>
                    </div>

                    <!-- Password -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="text-xs font-medium text-text-secondary">Password</label>
                            <Link
                                v-if="canResetPassword"
                                :href="route('password.request')"
                                class="text-xs text-brand hover:underline"
                            >
                                Forgot password?
                            </Link>
                        </div>
                        <div class="relative">
                            <Lock class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-text-tertiary" />
                            <input
                                v-model="form.password"
                                :type="showPassword ? 'text' : 'password'"
                                autocomplete="current-password"
                                placeholder="Enter your password"
                                class="input pl-9 pr-10"
                                :class="{ 'border-status-danger ring-status-danger/20 ring-1': form.errors.password }"
                                required
                            />
                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-text-tertiary hover:text-text-secondary"
                            >
                                <Eye v-if="!showPassword" class="w-4 h-4" />
                                <EyeOff v-else class="w-4 h-4" />
                            </button>
                        </div>
                        <p v-if="form.errors.password" class="mt-1 text-xs text-status-danger">{{ form.errors.password }}</p>
                    </div>

                    <!-- Remember me -->
                    <div class="flex items-center gap-2">
                        <input
                            id="remember"
                            v-model="form.remember"
                            type="checkbox"
                            class="w-4 h-4 rounded border-border text-brand-solid focus:ring-brand"
                        />
                        <label for="remember" class="text-sm text-text-secondary">Remember me for 30 days</label>
                    </div>

                    <!-- Submit -->
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="btn-primary w-full justify-center"
                    >
                        <span v-if="!form.processing">Sign in</span>
                        <span v-else class="flex items-center gap-2">
                            <svg class="animate-spin w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                            </svg>
                            Signing in...
                        </span>
                        <ArrowRight v-if="!form.processing" class="w-4 h-4" />
                    </button>
                </form>

                <p class="mt-6 text-center text-sm text-text-secondary">
                    Don't have an account?
                    <Link :href="route('register')" class="text-brand font-medium hover:underline">Create one</Link>
                </p>
            </div>
        </div>
    </div>
</template>
