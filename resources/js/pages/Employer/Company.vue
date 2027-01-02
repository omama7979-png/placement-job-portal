
<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { watch } from 'vue';

type Company = {
    name: string;
    website: string | null;
    industry: string | null;
    location: string | null;
    description: string | null;
    logo_path: string | null;
};

const props = defineProps<{
    company: Company | null;
}>();

const form = useForm({
    name: props.company?.name ?? '',
    website: props.company?.website ?? '',
    industry: props.company?.industry ?? '',
    location: props.company?.location ?? '',
    description: props.company?.description ?? '',
    logo_path: props.company?.logo_path ?? '',
});

watch(
    () => props.company,
    (company) => {
        form.name = company?.name ?? '';
        form.website = company?.website ?? '';
        form.industry = company?.industry ?? '';
        form.location = company?.location ?? '';
        form.description = company?.description ?? '';
        form.logo_path = company?.logo_path ?? '';
    },
    { immediate: true },
);
function submit() {
    form.post('/employer/company');
}
</script>

<template>
    <Head title="Company Profile" />

    <div class="mx-auto max-w-4xl space-y-6 p-4 sm:p-6">
            <div>
                <h1 class="text-2xl font-bold">Company Profile</h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Manage your company's information.
                </p>
            </div>

            <form
                @submit.prevent="submit"
                class="space-y-5 rounded-xl border bg-card p-5 shadow-sm"
            >
                <div>
                    <label for="name" class="mb-2 block text-sm font-medium">
                        Company Name *
                    </label>
                    <input
                        id="name"
                        v-model="form.name"
                        type="text"
                        required
                        maxlength="255"
                        class="w-full rounded-lg border bg-background px-3 py-2"
                    />
                    <p v-if="form.errors.name" class="mt-1 text-sm text-destructive">
                        {{ form.errors.name }}
                    </p>
                </div>

                <div>
                    <label for="website" class="mb-2 block text-sm font-medium">
                        Website
                    </label>
                    <input
                        id="website"
                        v-model="form.website"
                        type="url"
                        placeholder="https://example.com"
                        class="w-full rounded-lg border bg-background px-3 py-2"
                    />
                    <p v-if="form.errors.website" class="mt-1 text-sm text-destructive">
                        {{ form.errors.website }}
                    </p>
                </div>

                <div>
                    <label for="industry" class="mb-2 block text-sm font-medium">
                        Industry
                    </label>
                    <input
                        id="industry"
                        v-model="form.industry"
                        type="text"
                        maxlength="255"
                        class="w-full rounded-lg border bg-background px-3 py-2"
                    />
                    <p v-if="form.errors.industry" class="mt-1 text-sm text-destructive">
                        {{ form.errors.industry }}
                    </p>
                </div>

                <div>
                    <label for="location" class="mb-2 block text-sm font-medium">
                        Location
                    </label>
                    <input
                        id="location"
                        v-model="form.location"
                        type="text"
                        maxlength="255"
                        class="w-full rounded-lg border bg-background px-3 py-2"
                    />
                    <p v-if="form.errors.location" class="mt-1 text-sm text-destructive">
                        {{ form.errors.location }}
                    </p>
                </div>

                <div>
                    <label for="description" class="mb-2 block text-sm font-medium">
                        Company Description
                    </label>
                    <textarea
                        id="description"
                        v-model="form.description"
                        rows="5"
                        class="w-full rounded-lg border bg-background px-3 py-2"
                    />
                    <p v-if="form.errors.description" class="mt-1 text-sm text-destructive">
                        {{ form.errors.description }}
                    </p>
                </div>

                <div>
                    <label for="logo_path" class="mb-2 block text-sm font-medium">
                        Logo Path
                    </label>
                    <input
                        id="logo_path"
                        v-model="form.logo_path"
                        type="text"
                        maxlength="255"
                        class="w-full rounded-lg border bg-background px-3 py-2"
                    />
                    <p v-if="form.errors.logo_path" class="mt-1 text-sm text-destructive">
                        {{ form.errors.logo_path }}
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="rounded-lg bg-primary px-5 py-2.5 text-sm font-semibold text-primary-foreground disabled:opacity-50"
                    >
                        {{ form.processing ? 'Saving...' : 'Save Company Profile' }}
                    </button>

                    <Link
                        href="/dashboard"
                        class="text-sm font-medium text-muted-foreground hover:underline"
                    >
                        Back to Dashboard
                    </Link>
                </div>
            </form>
    </div>
</template>
