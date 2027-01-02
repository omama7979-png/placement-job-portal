
<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

type StatusCount = {
    status: string;
    total: number;
};

type CandidateData = {
    profile_completeness: number;
    total_applications: number;
    status_counts: StatusCount[];
    recent_applications: {
        id: number;
        title: string;
        company: string;
        status: string;
        applied_at: string | null;
    }[];
};

type EmployerData = {
    published_jobs: number;
    draft_jobs: number;
    total_applicants: number;
    status_counts: StatusCount[];
};

defineProps<{
    role: string;
    candidate: CandidateData | null;
    employer: EmployerData | null;
}>();

const formatStatus = (status: string) =>
    status.replaceAll('_', ' ').replace(/\b\w/g, (letter) => letter.toUpperCase());

const formatDate = (date: string | null) => {
    if (!date) return 'Date unavailable';

    return new Date(date).toLocaleDateString(undefined, {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    });
};
</script>

<template>
    <Head title="Dashboard" />

    <main class="min-h-full space-y-6 p-4 sm:p-6 lg:p-8">

        <!-- Dashboard Header -->
        <header class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">
                    Dashboard
                </h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Welcome back, {{ $page.props.auth.user.name }}!
                    Here's your account overview.
                </p>
            </div>

            <span class="rounded-full bg-primary/10 px-4 py-1.5 text-sm font-semibold text-primary">
                {{ formatStatus(role) }}
            </span>
        </header>

        <!-- Candidate Dashboard -->
        <template v-if="role === 'candidate' && candidate">

            <!-- Candidate Statistics -->
            <section class="grid gap-4 sm:grid-cols-2">

                <!-- Profile Completeness -->
                <div class="rounded-xl border bg-card p-5 shadow-sm">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-sm font-medium text-muted-foreground">
                            Profile completeness
                        </p>
                        <span class="text-sm font-semibold text-primary">
                            {{ candidate.profile_completeness }}%
                        </span>
                    </div>

                    <p class="mt-3 text-3xl font-bold">
                        {{ candidate.profile_completeness }}%
                    </p>

                    <div
                        class="mt-4 h-3 overflow-hidden rounded-full bg-muted"
                        role="progressbar"
                        :aria-valuenow="candidate.profile_completeness"
                        aria-valuemin="0"
                        aria-valuemax="100"
                    >
                        <div
                            class="h-full rounded-full bg-primary transition-all duration-500"
                            :style="{
                                width: `${Math.min(100, Math.max(0, candidate.profile_completeness))}%`,
                            }"
                        />
                    </div>

                    <p class="mt-2 text-xs text-muted-foreground">
                        {{
                            candidate.profile_completeness === 100
                                ? 'Your profile is complete!'
                                : 'Complete your profile to present your qualifications.'
                        }}
                    </p>

                    <Link
                        href="/candidate/profile"
                        class="mt-4 inline-flex text-sm font-semibold text-primary hover:underline"
                    >
                        Update profile →
                    </Link>
                </div>

                <!-- Applications -->
                <div class="rounded-xl border bg-card p-5 shadow-sm">
                    <p class="text-sm font-medium text-muted-foreground">
                        Total applications
                    </p>

                    <p class="mt-3 text-3xl font-bold">
                        {{ candidate.total_applications }}
                    </p>

                    <p class="mt-2 text-xs text-muted-foreground">
                        Applications submitted through your account.
                    </p>

                    <Link
                        href="/opportunities"
                        class="mt-4 inline-flex text-sm font-semibold text-primary hover:underline"
                    >
                        Browse opportunities →
                    </Link>
                </div>
            </section>

            <!-- Application Status -->
            <section class="rounded-xl border bg-card p-5 shadow-sm">
                <div>
                    <h2 class="text-lg font-semibold">
                        Applications by status
                    </h2>
                    <p class="mt-1 text-sm text-muted-foreground">
                        Overview of your application progress.
                    </p>
                </div>

                <div
                    v-if="candidate.status_counts.length"
                    class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-3"
                >
                    <div
                        v-for="item in candidate.status_counts"
                        :key="item.status"
                        class="rounded-lg border bg-muted/30 p-4"
                    >
                        <p class="text-sm text-muted-foreground">
                            {{ formatStatus(item.status) }}
                        </p>
                        <p class="mt-2 text-2xl font-bold">
                            {{ item.total }}
                        </p>
                    </div>
                </div>

                <div
                    v-else
                    class="mt-5 rounded-lg bg-muted/40 p-5 text-center"
                >
                    <p class="font-medium">No applications yet</p>
                    <p class="mt-1 text-sm text-muted-foreground">
                        Explore available opportunities and submit your first application.
                    </p>
                    <Link
                        href="/opportunities"
                        class="mt-3 inline-flex text-sm font-semibold text-primary hover:underline"
                    >
                        Explore opportunities →
                    </Link>
                </div>
            </section>

            <!-- Recent Applications -->
            <section class="rounded-xl border bg-card p-5 shadow-sm">
                <div>
                    <h2 class="text-lg font-semibold">
                        Recent application activity
                    </h2>
                    <p class="mt-1 text-sm text-muted-foreground">
                        Your latest submitted applications and their statuses.
                    </p>
                </div>

                <div
                    v-if="candidate.recent_applications.length"
                    class="mt-4 divide-y"
                >
                    <div
                        v-for="application in candidate.recent_applications"
                        :key="application.id"
                        class="flex flex-wrap items-center justify-between gap-3 py-4"
                    >
                        <div class="min-w-0">
                            <p class="truncate font-semibold">
                                {{ application.title }}
                            </p>
                            <p class="mt-1 text-sm text-muted-foreground">
                                {{ application.company }}
                            </p>
                            <p class="mt-1 text-xs text-muted-foreground">
                                Applied: {{ formatDate(application.applied_at) }}
                            </p>
                        </div>

                        <span
                            class="shrink-0 rounded-full bg-primary/10 px-3 py-1 text-xs font-semibold text-primary"
                        >
                            {{ formatStatus(application.status) }}
                        </span>
                    </div>
                </div>

                <div
                    v-else
                    class="mt-5 rounded-lg bg-muted/40 p-5 text-center"
                >
                    <p class="font-medium">No recent activity</p>
                    <p class="mt-1 text-sm text-muted-foreground">
                        Your application activity will appear here when you apply.
                    </p>
                </div>
            </section>
        </template>

        <!-- Employer Dashboard -->
        <template v-else-if="role === 'employer' && employer">

            <!-- Employer Statistics -->
            <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">

                <div class="rounded-xl border bg-card p-5 shadow-sm">
                    <p class="text-sm font-medium text-muted-foreground">
                        Published opportunities
                    </p>
                    <p class="mt-3 text-3xl font-bold">
                        {{ employer.published_jobs }}
                    </p>
                    <p class="mt-2 text-xs text-muted-foreground">
                        Currently active opportunities.
                    </p>
                </div>

                <div class="rounded-xl border bg-card p-5 shadow-sm">
                    <p class="text-sm font-medium text-muted-foreground">
                        Draft opportunities
                    </p>
                    <p class="mt-3 text-3xl font-bold">
                        {{ employer.draft_jobs }}
                    </p>
                    <p class="mt-2 text-xs text-muted-foreground">
                        Opportunities saved as drafts.
                    </p>
                </div>

                <div class="rounded-xl border bg-card p-5 shadow-sm">
                    <p class="text-sm font-medium text-muted-foreground">
                        Total applicants
                    </p>
                    <p class="mt-3 text-3xl font-bold">
                        {{ employer.total_applicants }}
                    </p>
                    <p class="mt-2 text-xs text-muted-foreground">
                        Applications received across your opportunities.
                    </p>
                </div>
            </section>

            <!-- Applicant Funnel -->
            <section class="rounded-xl border bg-card p-5 shadow-sm">
                <h2 class="text-lg font-semibold">
                    Applicant overview
                </h2>
                <p class="mt-1 text-sm text-muted-foreground">
                    Applications grouped by their current status.
                </p>

                <div
                    v-if="employer.status_counts.length"
                    class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-3"
                >
                    <div
                        v-for="item in employer.status_counts"
                        :key="item.status"
                        class="rounded-lg border bg-muted/30 p-4"
                    >
                        <p class="text-sm text-muted-foreground">
                            {{ formatStatus(item.status) }}
                        </p>
                        <p class="mt-2 text-2xl font-bold">
                            {{ item.total }}
                        </p>
                    </div>
                </div>

                <div
                    v-else
                    class="mt-5 rounded-lg bg-muted/40 p-5 text-center"
                >
                    <p class="font-medium">No applicants yet</p>
                    <p class="mt-1 text-sm text-muted-foreground">
                        Applicant statistics will appear when candidates apply.
                    </p>
                </div>
            </section>

            <!-- Employer Quick Action -->
            <section class="rounded-xl border bg-card p-5 shadow-sm">
                <h2 class="text-lg font-semibold">
                    Manage opportunities
                </h2>

                <p class="mt-1 text-sm text-muted-foreground">
                    Create and manage your company's opportunities from one place.
                </p>

                <Link
                    href="/employer/opportunities"
                    class="mt-5 inline-flex items-center justify-center rounded-lg bg-primary px-5 py-2.5 text-sm font-semibold text-primary-foreground transition-opacity hover:opacity-90"
                >
                    + Post Opportunity
                </Link>
            </section>
        </template>

        <!-- Fallback -->
        <section
            v-else
            class="rounded-xl border bg-card p-6 shadow-sm"
        >
            <h2 class="font-semibold">
                Welcome
            </h2>
            <p class="mt-2 text-sm text-muted-foreground">
                Your dashboard information is not available for this account.
            </p>
        </section>
    </main>
</template>
