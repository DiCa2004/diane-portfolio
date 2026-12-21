
<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';

interface Project {
    id: number;
    title: string;
    description: string;
    technologies: string | null;
    is_published: boolean;
    sort_order: number;
}

interface ProjectPaginator {
    data: Project[];
    current_page: number;
    last_page: number;
    from: number | null;
    to: number | null;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
}

defineProps<{
    projects: ProjectPaginator;
}>();

function deleteProject(project: Project) {
    const confirmed = window.confirm(
        `Are you sure you want to delete "${project.title}"? This action cannot be undone.`,
    );

    if (confirmed) {
        router.delete(`/admin/projects/${project.id}`, {
            preserveScroll: true,
        });
    }
}
</script>

<template>
    <Head title="Manage Projects" />

    <div class="flex flex-col gap-6 p-4 md:p-6">

        <!-- Page Heading -->
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-2xl font-bold tracking-tight">
                    Manage Projects
                </h1>

                <p class="mt-1 text-sm text-muted-foreground">
                    Add, organize, and manage the projects displayed in your portfolio.
                </p>
            </div>

            <Link
                href="/admin/projects/create"
                class="inline-flex items-center justify-center rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground transition hover:opacity-90"
            >
                + Add Project
            </Link>
        </div>

        <!-- Project Count -->
        <div class="rounded-xl border border-sidebar-border bg-card p-5 shadow-sm">
            <p class="text-sm text-muted-foreground">
                Total Projects
            </p>

            <p class="mt-2 text-3xl font-bold">
                {{ projects.total }}
            </p>
        </div>

        <!-- Projects List -->
        <section class="overflow-hidden rounded-xl border border-sidebar-border bg-card shadow-sm">

            <div class="border-b border-sidebar-border p-5">
                <h2 class="font-semibold">
                    Your Projects
                </h2>

                <p class="mt-1 text-sm text-muted-foreground">
                    All projects saved in your database.
                </p>
            </div>

            <!-- Empty State -->
            <div
                v-if="projects.data.length === 0"
                class="flex flex-col items-center px-6 py-16 text-center"
            >
                <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-muted text-2xl">
                    +
                </div>

                <h3 class="text-lg font-semibold">
                    No projects yet
                </h3>

                <p class="mt-2 max-w-sm text-sm text-muted-foreground">
                    Start building your portfolio by adding your first project.
                </p>

                <Link
                    href="/admin/projects/create"
                    class="mt-5 rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:opacity-90"
                >
                    Add Your First Project
                </Link>
            </div>

            <!-- Project Cards -->
            <div v-else class="divide-y divide-sidebar-border">

                <article
                    v-for="project in projects.data"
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
                                    project.is_published
                                        ? 'Published'
                                        : 'Draft'
                                }}
                            </span>
                        </div>

                        <p class="mt-2 line-clamp-2 text-sm text-muted-foreground">
                            {{ project.description }}
                        </p>

                        <p class="mt-2 text-xs text-muted-foreground">
                            <span class="font-medium">
                                Technologies:
                            </span>

                            {{ project.technologies || 'Not specified' }}
                        </p>

                    </div>

                    <!-- Project Actions -->
                    <div class="flex flex-wrap items-center gap-2">

                        <Link
                            :href="`/admin/projects/${project.id}`"
                            class="rounded-lg border border-sidebar-border px-3 py-2 text-sm hover:bg-muted"
                        >
                            View
                        </Link>

                        <Link
                            :href="`/admin/projects/${project.id}/edit`"
                            class="rounded-lg border border-sidebar-border px-3 py-2 text-sm hover:bg-muted"
                        >
                            Edit
                        </Link>

                        <button
                            type="button"
                            @click="deleteProject(project)"
                            class="rounded-lg border border-red-200 px-3 py-2 text-sm text-red-600 hover:bg-red-50 dark:border-red-900 dark:hover:bg-red-950"
                        >
                            Delete
                        </button>

                    </div>
                </article>

            </div>

            <!-- Pagination -->
            <div
                v-if="projects.last_page > 1"
                class="flex flex-col justify-between gap-3 border-t border-sidebar-border p-4 sm:flex-row sm:items-center"
            >
                <p class="text-sm text-muted-foreground">
                    Showing {{ projects.from }}–{{ projects.to }}
                    of {{ projects.total }} projects
                </p>

                <div class="flex items-center gap-2">

                    <Link
                        v-if="projects.prev_page_url"
                        :href="projects.prev_page_url"
                        class="rounded-lg border border-sidebar-border px-3 py-2 text-sm hover:bg-muted"
                    >
                        Previous
                    </Link>

                    <span class="px-3 text-sm text-muted-foreground">
                        Page {{ projects.current_page }} of {{ projects.last_page }}
                    </span>

                    <Link
                        v-if="projects.next_page_url"
                        :href="projects.next_page_url"
                        class="rounded-lg border border-sidebar-border px-3 py-2 text-sm hover:bg-muted"
                    >
                        Next
                    </Link>

                </div>
            </div>

        </section>

    </div>
</template>
