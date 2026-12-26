<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';

interface Skill {
    id: number;
    name: string;
    description: string | null;
    sort_order: number;
    is_visible: boolean;
}

interface SkillPaginator {
    data: Skill[];
    current_page: number;
    last_page: number;
    from: number | null;
    to: number | null;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
}

const props = defineProps<{
    skills: SkillPaginator;
}>();

function deleteSkill(skill: Skill) {
    const confirmed = window.confirm(
        `Are you sure you want to delete "${skill.name}"? This action cannot be undone.`,
    );

    if (confirmed) {
        router.delete(`/admin/skills/${skill.id}`, {
            preserveScroll: true,
        });
    }
}
</script>

<template>
    <Head title="Manage Skills" />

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
                    Manage Skills
                </h1>

                <p class="mt-1 text-sm text-muted-foreground">
                    Add, organize, and manage the skills displayed on your
                    portfolio.
                </p>
            </div>

            <Link
                href="/admin/skills/create"
                class="inline-flex items-center justify-center rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-primary-foreground transition hover:opacity-90"
            >
                + Add Skill
            </Link>
        </div>

        <!-- Skill Count -->
        <div
            class="rounded-xl border border-sidebar-border bg-card p-5 shadow-sm"
        >
            <p class="text-sm text-muted-foreground">Total Skills</p>

            <p class="mt-2 text-3xl font-bold tabular-nums">
                {{ skills.total }}
            </p>

            <p class="mt-1 text-xs text-muted-foreground">
                All skills saved in your database
            </p>
        </div>

        <!-- Skills List -->
        <section
            class="overflow-hidden rounded-xl border border-sidebar-border bg-card shadow-sm"
        >
            <div class="border-b border-sidebar-border p-5">
                <h2 class="font-semibold">Your Skills</h2>

                <p class="mt-1 text-sm text-muted-foreground">
                    Manage the skills and descriptions shown on your public
                    portfolio.
                </p>
            </div>

            <!-- Empty State -->
            <div
                v-if="skills.data.length === 0"
                class="flex flex-col items-center px-6 py-16 text-center"
            >
                <div
                    class="mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-muted text-2xl"
                >
                    +
                </div>

                <h3 class="text-lg font-semibold">No skills added yet</h3>

                <p class="mt-2 max-w-sm text-sm text-muted-foreground">
                    Start by adding your first skill.
                </p>

                <Link
                    href="/admin/skills/create"
                    class="mt-5 rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-primary-foreground transition hover:opacity-90"
                >
                    Add Your First Skill
                </Link>
            </div>

            <!-- Skills Records -->
            <div v-else class="divide-y divide-sidebar-border">
                <article
                    v-for="skill in skills.data"
                    :key="skill.id"
                    class="flex flex-col justify-between gap-4 p-5 sm:flex-row sm:items-center"
                >
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="font-semibold">
                                {{ skill.name }}
                            </h3>

                            <span
                                :class="
                                    skill.is_visible
                                        ? 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400'
                                        : 'bg-muted text-muted-foreground'
                                "
                                class="rounded-full px-2.5 py-1 text-xs font-medium"
                            >
                                {{ skill.is_visible ? 'Visible' : 'Hidden' }}
                            </span>
                        </div>

                        <p class="mt-2 text-sm text-muted-foreground">
                            {{
                                skill.description || 'No description provided.'
                            }}
                        </p>

                        <p class="mt-2 text-xs text-muted-foreground">
                            Display Order: {{ skill.sort_order }}
                        </p>
                    </div>

                    <!-- Actions -->
                    <div class="flex flex-wrap items-center gap-2">
                        <Link
                            :href="`/admin/skills/${skill.id}/edit`"
                            class="rounded-lg border border-sidebar-border px-3 py-2 text-sm transition hover:bg-muted"
                        >
                            Edit
                        </Link>

                        <button
                            type="button"
                            @click="deleteSkill(skill)"
                            class="rounded-lg border border-red-200 px-3 py-2 text-sm text-red-600 transition hover:bg-red-50 dark:border-red-900 dark:hover:bg-red-950"
                        >
                            Delete
                        </button>
                    </div>
                </article>
            </div>

            <!-- Pagination -->
            <div
                v-if="skills.last_page > 1"
                class="flex flex-col justify-between gap-3 border-t border-sidebar-border p-4 sm:flex-row sm:items-center"
            >
                <p class="text-sm text-muted-foreground">
                    Showing {{ skills.from }}–{{ skills.to }} of
                    {{ skills.total }} skills
                </p>

                <div class="flex items-center gap-2">
                    <Link
                        v-if="skills.prev_page_url"
                        :href="skills.prev_page_url"
                        class="rounded-lg border border-sidebar-border px-3 py-2 text-sm hover:bg-muted"
                    >
                        Previous
                    </Link>

                    <span class="px-3 text-sm text-muted-foreground">
                        Page {{ skills.current_page }} of {{ skills.last_page }}
                    </span>

                    <Link
                        v-if="skills.next_page_url"
                        :href="skills.next_page_url"
                        class="rounded-lg border border-sidebar-border px-3 py-2 text-sm hover:bg-muted"
                    >
                        Next
                    </Link>
                </div>
            </div>
        </section>
    </div>
</template>
