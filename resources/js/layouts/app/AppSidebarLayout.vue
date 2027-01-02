<script setup lang="ts">
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';

import AppContent from '@/components/AppContent.vue';
import AppShell from '@/components/AppShell.vue';
import AppSidebar from '@/components/AppSidebar.vue';
import AppSidebarHeader from '@/components/AppSidebarHeader.vue';
import { Toaster } from '@/components/ui/sonner';

import type { BreadcrumbItem } from '@/types';

type Props = {
    breadcrumbs?: BreadcrumbItem[];
};

withDefaults(defineProps<Props>(), {
    breadcrumbs: () => [],
});

const page = usePage();

const flash = computed(
    () =>
        page.props.flash as
            | {
                  success?: string | null;
                  error?: string | null;
              }
            | undefined,
);
</script>

<template>
    <AppShell variant="sidebar">
        <AppSidebar />

        <AppContent variant="sidebar" class="min-w-0 overflow-x-clip">
            <AppSidebarHeader :breadcrumbs="breadcrumbs" />

            <!-- Success notification -->
            <div
                v-if="flash?.success"
                role="status"
                class="mx-4 mt-4 rounded-lg border border-green-500/30 bg-green-500/10 px-4 py-3 text-sm text-green-700 sm:mx-6 dark:text-green-400"
            >
                {{ flash.success }}
            </div>

            <!-- Error notification -->
            <div
                v-if="flash?.error"
                role="alert"
                class="mx-4 mt-4 rounded-lg border border-destructive/30 bg-destructive/10 px-4 py-3 text-sm text-destructive sm:mx-6"
            >
                {{ flash.error }}
            </div>

            <slot />
        </AppContent>

        <Toaster />
    </AppShell>
</template>
