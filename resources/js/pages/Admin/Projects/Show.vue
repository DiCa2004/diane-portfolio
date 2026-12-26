<script setup lang="ts">
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';

interface Project {
    id: number;
    title: string;
    description: string;
    technologies: string | null;
    image_path: string | null;
    document_path: string | null;
    is_published: boolean;
    sort_order: number;
    created_at: string;
    updated_at: string;
}

const props = defineProps<{
    project: Project;
}>();

const imageUrl = computed(() =>
    props.project.image_path ? `/storage/${props.project.image_path}` : null,
);

const documentUrl = computed(() =>
    props.project.document_path
        ? `/storage/${props.project.document_path}`
        : null,
);
</script>

<template>
    <Head :title="props.project.title" />

    <div class="mx-auto flex max-w-4xl flex-col gap-6 p-4 md:p-6">
        <div>
            <Link
                href="/admin/projects"
                class="text-sm text-muted-foreground hover:text-foreground"
            >
                ← Back to Projects
            </Link>

            <div
                class="mt-4 flex flex-col justify-between gap-3 sm:flex-row sm:items-center"
            >
                <div>
                    <h1 class="text-2xl font-bold">Project Details</h1>
                    <p class="mt-1 text-sm text-muted-foreground">
                        View the complete information of this project.
                    </p>
                </div>

                <Link
                    :href="`/admin/projects/${props.project.id}/edit`"
                    class="rounded-lg bg-primary px-4 py-2 text-center text-sm font-medium text-primary-foreground hover:opacity-90"
                >
                    Edit Project
                </Link>
            </div>
        </div>

        <section
            class="overflow-hidden rounded-xl border border-sidebar-border bg-card shadow-sm"
        >
            <div v-if="imageUrl" class="border-b border-sidebar-border">
                <img
                    :src="imageUrl"
                    :alt="props.project.title"
                    class="max-h-96 w-full object-cover"
                />
            </div>

            <div v-else class="flex h-48 items-center justify-center bg-muted">
                <p class="text-sm text-muted-foreground">
                    No project image uploaded.
                </p>
            </div>

            <div class="space-y-6 p-6">
                <div class="flex flex-wrap items-center gap-3">
                    <h2 class="text-xl font-bold">
                        {{ props.project.title }}
                    </h2>

                    <span
                        :class="
                            props.project.is_published
                                ? 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400'
                                : 'bg-muted text-muted-foreground'
                        "
                        class="rounded-full px-3 py-1 text-xs font-medium"
                    >
                        {{ props.project.is_published ? 'Published' : 'Draft' }}
                    </span>
                </div>

                <div>
                    <h3 class="mb-2 text-sm font-semibold">Description</h3>
                    <p
                        class="text-sm leading-7 whitespace-pre-wrap text-muted-foreground"
                    >
                        {{ props.project.description }}
                    </p>
                </div>

                <div>
                    <h3 class="mb-2 text-sm font-semibold">
                        Technologies Used
                    </h3>
                    <p class="text-sm text-muted-foreground">
                        {{ props.project.technologies || 'Not specified' }}
                    </p>
                </div>

                <div>
                    <h3 class="mb-2 text-sm font-semibold">Project Document</h3>

                    <a
                        v-if="documentUrl"
                        :href="documentUrl"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="text-sm font-medium text-primary underline underline-offset-4"
                    >
                        View Project PDF
                    </a>

                    <p v-else class="text-sm text-muted-foreground">
                        No document uploaded.
                    </p>
                </div>

                <div
                    class="grid gap-4 border-t border-sidebar-border pt-5 sm:grid-cols-2"
                >
                    <div>
                        <p class="text-xs text-muted-foreground">
                            Display Order
                        </p>
                        <p class="mt-1 text-sm font-medium">
                            {{ props.project.sort_order }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-muted-foreground">Project ID</p>
                        <p class="mt-1 text-sm font-medium">
                            #{{ props.project.id }}
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </div>
</template>
