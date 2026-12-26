<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { dashboard } from '@/routes';

interface DashboardProject {
    id: number;
    title: string;
    is_published: boolean;
}

const props = defineProps<{
    stats: {
        totalProjects: number;
        publishedProjects: number;
        draftProjects: number;
    };
    recentProjects: DashboardProject[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
        ],
    },
});
</script>

<template>
    <Head title="Dashboard" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <!-- Page Heading -->
        <div
            class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center"
        >
            <div>
                <h1 class="text-2xl font-bold tracking-tight">
                    Portfolio Dashboard
                </h1>

                <p class="mt-1 text-sm text-muted-foreground">
                    Manage your portfolio and monitor your projects.
                </p>
            </div>

            <Link
                href="/admin/projects/create"
                class="inline-flex items-center justify-center rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-primary-foreground transition hover:opacity-90"
            >
                + Add New Project
            </Link>
        </div>

        <!-- Statistics -->
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <!-- Total Projects -->
            <div
                class="rounded-xl border border-sidebar-border bg-card p-5 shadow-sm"
            >
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-muted-foreground">
                        Total Projects
                    </p>

                    <span
                        class="flex h-10 w-10 items-center justify-center rounded-lg bg-violet-100 text-lg text-violet-700 dark:bg-violet-900/30 dark:text-violet-400"
                    >
                        ▦
                    </span>
                </div>

                <p class="mt-4 text-3xl font-bold tabular-nums">
                    {{ props.stats.totalProjects }}
                </p>

                <p class="mt-1 text-xs text-muted-foreground">
                    All projects in your database
                </p>
            </div>

            <!-- Published Projects -->
            <div
                class="rounded-xl border border-sidebar-border bg-card p-5 shadow-sm"
            >
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-muted-foreground">
                        Published Projects
                    </p>

                    <span
                        class="flex h-10 w-10 items-center justify-center rounded-lg bg-green-100 text-lg text-green-700 dark:bg-green-900/30 dark:text-green-400"
                    >
                        ✓
                    </span>
                </div>

                <p class="mt-4 text-3xl font-bold tabular-nums">
                    {{ props.stats.publishedProjects }}
                </p>

                <p class="mt-1 text-xs text-muted-foreground">
                    Visible on your public portfolio
                </p>
            </div>

            <!-- Draft Projects -->
            <div
                class="rounded-xl border border-sidebar-border bg-card p-5 shadow-sm"
            >
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-muted-foreground">
                        Draft Projects
                    </p>

                    <span
                        class="flex h-10 w-10 items-center justify-center rounded-lg bg-amber-100 text-lg text-amber-700 dark:bg-amber-900/30 dark:text-amber-400"
                    >
                        ◷
                    </span>
                </div>

                <p class="mt-4 text-3xl font-bold tabular-nums">
                    {{ props.stats.draftProjects }}
                </p>

                <p class="mt-1 text-xs text-muted-foreground">
                    Saved but not yet published
                </p>
            </div>
        </div>

        <!-- Recent Projects -->
        <section
            class="overflow-hidden rounded-xl border border-sidebar-border bg-card shadow-sm"
        >
            <div
                class="flex flex-col justify-between gap-3 border-b border-sidebar-border p-5 sm:flex-row sm:items-center"
            >
                <div>
                    <h2 class="font-semibold">Recent Projects</h2>

                    <p class="mt-1 text-sm text-muted-foreground">
                        Your latest projects added to the portfolio.
                    </p>
                </div>

                <Link
                    href="/admin/projects"
                    class="text-sm font-medium text-primary hover:underline"
                >
                    View All Projects →
                </Link>
            </div>

            <!-- Empty State -->
            <div
                v-if="props.recentProjects.length === 0"
                class="px-6 py-12 text-center"
            >
                <div
                    class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-muted text-xl"
                >
                    +
                </div>

                <h3 class="mt-4 font-semibold">No projects yet</h3>

                <p class="mt-2 text-sm text-muted-foreground">
                    Add your first project to start building your portfolio.
                </p>

                <Link
                    href="/admin/projects/create"
                    class="mt-5 inline-flex rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:opacity-90"
                >
                    Add Your First Project
                </Link>
            </div>

            <!-- Projects List -->
            <div v-else class="divide-y divide-sidebar-border">
                <article
                    v-for="project in props.recentProjects"
                    :key="project.id"
                    class="flex flex-col justify-between gap-4 p-5 sm:flex-row sm:items-center"
                >
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="font-semibold">
                                {{ project.title }}
                            </h3>

                            <span
                                :class="
                                    project.is_published
                                        ? 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400'
                                        : 'bg-muted text-muted-foreground'
                                "
                                class="rounded-full px-2.5 py-1 text-xs font-medium"
                            >
                                {{
                                    project.is_published ? 'Published' : 'Draft'
                                }}
                            </span>
                        </div>

                        <p class="mt-1 text-xs text-muted-foreground">
                            Project ID: #{{ project.id }}
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <Link
                            :href="`/admin/projects/${project.id}`"
                            class="rounded-lg border border-sidebar-border px-3 py-2 text-sm transition hover:bg-muted"
                        >
                            View
                        </Link>

                        <Link
                            :href="`/admin/projects/${project.id}/edit`"
                            class="rounded-lg border border-sidebar-border px-3 py-2 text-sm transition hover:bg-muted"
                        >
                            Edit
                        </Link>
                    </div>
                </article>
            </div>
        </section>

        <!-- Quick Access -->
        <section>
            <h2 class="mb-4 font-semibold">Quick Access</h2>

            <div class="grid gap-4 sm:grid-cols-2">
                <Link
                    href="/admin/projects"
                    class="rounded-xl border border-sidebar-border bg-card p-5 shadow-sm transition hover:border-primary/50 hover:shadow-md"
                >
                    <h3 class="font-semibold">Manage Projects</h3>

                    <p class="mt-2 text-sm text-muted-foreground">
                        View, edit, publish, and delete your portfolio projects.
                    </p>

                    <p class="mt-4 text-sm font-medium text-primary">
                        Open Project Management →
                    </p>
                </Link>

                <Link
                    href="/"
                    class="rounded-xl border border-sidebar-border bg-card p-5 shadow-sm transition hover:border-primary/50 hover:shadow-md"
                >
                    <h3 class="font-semibold">View Public Portfolio</h3>

                    <p class="mt-2 text-sm text-muted-foreground">
                        Preview the website visitors see when they open your
                        portfolio.
                    </p>

                    <p class="mt-4 text-sm font-medium text-primary">
                        Visit Homepage →
                    </p>
                </Link>
            </div>
        </section>
    </div>
</template>
