<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';

interface Experience {
    id: number;
    category: string;
    institution: string;
    details: string;
    year: string;
    sort_order: number;
    is_visible: boolean;
}

interface ExperiencePaginator {
    data: Experience[];
    current_page: number;
    last_page: number;
    from: number | null;
    to: number | null;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
}

defineProps<{
    experiences: ExperiencePaginator;
}>();

function deleteExperience(experience: Experience) {
    const confirmed = window.confirm(
        `Are you sure you want to delete "${experience.institution}"? This action cannot be undone.`,
    );

    if (confirmed) {
        router.delete(`/admin/education/${experience.id}`, {
            preserveScroll: true,
        });
    }
}
</script>

<template>
    <Head title="Manage Education and Experience" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <!-- Page Heading -->
        <div
            class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center"
        >
            <div>
                <Link
                    href="/dashboard"
                    class="text-sm text-muted-foreground hover:text-foreground"
                >
                    ← Back to Dashboard
                </Link>

                <h1 class="mt-3 text-2xl font-bold tracking-tight">
                    Education and Experience
                </h1>

                <p class="mt-1 text-sm text-muted-foreground">
                    Add, organize, and manage your educational background and
                    experiences.
                </p>
            </div>

            <Link
                href="/admin/education/create"
                class="inline-flex items-center justify-center rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-primary-foreground transition hover:opacity-90"
            >
                + Add Record
            </Link>
        </div>

        <!-- Total Records -->
        <div
            class="rounded-xl border border-sidebar-border bg-card p-5 shadow-sm"
        >
            <p class="text-sm text-muted-foreground">Total Records</p>

            <p class="mt-2 text-3xl font-bold tabular-nums">
                {{ experiences.total }}
            </p>

            <p class="mt-1 text-xs text-muted-foreground">
                Education and experience records saved in your database
            </p>
        </div>

        <!-- Records List -->
        <section
            class="overflow-hidden rounded-xl border border-sidebar-border bg-card shadow-sm"
        >
            <div class="border-b border-sidebar-border p-5">
                <h2 class="font-semibold">Your Education and Experience</h2>

                <p class="mt-1 text-sm text-muted-foreground">
                    Manage the records displayed on your public portfolio.
                </p>
            </div>

            <!-- Empty State -->
            <div
                v-if="experiences.data.length === 0"
                class="flex flex-col items-center px-6 py-16 text-center"
            >
                <div
                    class="mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-muted text-2xl"
                >
                    +
                </div>

                <h3 class="text-lg font-semibold">No records added yet</h3>

                <p class="mt-2 max-w-sm text-sm text-muted-foreground">
                    Start by adding your educational background or first
                    experience.
                </p>

                <Link
                    href="/admin/education/create"
                    class="mt-5 rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-primary-foreground transition hover:opacity-90"
                >
                    Add Your First Record
                </Link>
            </div>

            <!-- Records -->
            <div v-else class="divide-y divide-sidebar-border">
                <article
                    v-for="experience in experiences.data"
                    :key="experience.id"
                    class="flex flex-col justify-between gap-4 p-5 sm:flex-row sm:items-center"
                >
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="font-semibold">
                                {{ experience.institution }}
                            </h3>

                            <span
                                class="rounded-full bg-violet-100 px-2.5 py-1 text-xs font-medium text-violet-700 dark:bg-violet-900/30 dark:text-violet-400"
                            >
                                {{ experience.category }}
                            </span>

                            <span
                                :class="
                                    experience.is_visible
                                        ? 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400'
                                        : 'bg-muted text-muted-foreground'
                                "
                                class="rounded-full px-2.5 py-1 text-xs font-medium"
                            >
                                {{
                                    experience.is_visible ? 'Visible' : 'Hidden'
                                }}
                            </span>
                        </div>

                        <p class="mt-2 text-sm text-muted-foreground">
                            {{ experience.details }}
                        </p>

                        <p class="mt-2 text-xs text-muted-foreground">
                            Year: {{ experience.year }}
                            <span class="mx-1">•</span>
                            Display Order: {{ experience.sort_order }}
                        </p>
                    </div>

                    <!-- Actions -->
                    <div class="flex flex-wrap items-center gap-2">
                        <Link
                            :href="`/admin/education/${experience.id}/edit`"
                            class="rounded-lg border border-sidebar-border px-3 py-2 text-sm transition hover:bg-muted"
                        >
                            Edit
                        </Link>

                        <button
                            type="button"
                            @click="deleteExperience(experience)"
                            class="rounded-lg border border-red-200 px-3 py-2 text-sm text-red-600 transition hover:bg-red-50 dark:border-red-900 dark:hover:bg-red-950"
                        >
                            Delete
                        </button>
                    </div>
                </article>
            </div>

            <!-- Pagination -->
            <div
                v-if="experiences.last_page > 1"
                class="flex flex-col justify-between gap-3 border-t border-sidebar-border p-4 sm:flex-row sm:items-center"
            >
                <p class="text-sm text-muted-foreground">
                    Showing {{ experiences.from }}–{{ experiences.to }} of
                    {{ experiences.total }} records
                </p>

                <div class="flex items-center gap-2">
                    <Link
                        v-if="experiences.prev_page_url"
                        :href="experiences.prev_page_url"
                        class="rounded-lg border border-sidebar-border px-3 py-2 text-sm hover:bg-muted"
                    >
                        Previous
                    </Link>

                    <span class="px-3 text-sm text-muted-foreground">
                        Page {{ experiences.current_page }} of
                        {{ experiences.last_page }}
                    </span>

                    <Link
                        v-if="experiences.next_page_url"
                        :href="experiences.next_page_url"
                        class="rounded-lg border border-sidebar-border px-3 py-2 text-sm hover:bg-muted"
                    >
                        Next
                    </Link>
                </div>
            </div>
        </section>
    </div>
</template>
