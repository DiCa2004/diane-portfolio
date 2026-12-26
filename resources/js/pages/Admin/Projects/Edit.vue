<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';

interface Project {
    id: number;
    title: string;
    description: string;
    technologies: string | null;
    image_path: string | null;
    document_path: string | null;
    is_published: boolean;
    sort_order: number;
}

const props = defineProps<{
    project: Project;
}>();

const form = useForm({
    title: props.project.title,
    description: props.project.description,
    technologies: props.project.technologies ?? '',
    image: null as File | null,
    document: null as File | null,
    is_published: props.project.is_published,
    sort_order: String(props.project.sort_order),
});

const textFieldClasses = {
    outer: 'w-full space-y-2',
    label: 'block text-sm font-medium text-foreground',
    inner: 'w-full',
    input: 'block w-full rounded-lg border border-input bg-background px-3 py-2 text-sm text-foreground outline-none focus:ring-2 focus:ring-ring',
    message: 'mt-1 text-sm text-red-500',
};

const textareaFieldClasses = {
    outer: 'w-full space-y-2',
    label: 'block text-sm font-medium text-foreground',
    inner: 'w-full',
    input: 'block min-h-[140px] w-full resize-y rounded-lg border border-input bg-background px-3 py-2 text-sm text-foreground outline-none focus:ring-2 focus:ring-ring',
    message: 'mt-1 text-sm text-red-500',
};

const checkboxFieldClasses = {
    outer: 'w-full',
    wrapper: 'flex items-center gap-3',
    input: 'h-4 w-4 rounded border border-input',
    label: 'text-sm font-medium text-foreground',
    message: 'mt-1 text-sm text-red-500',
};

function handleImageChange(event: Event) {
    const target = event.target as HTMLInputElement;
    form.image = target.files?.[0] ?? null;
}

function handleDocumentChange(event: Event) {
    const target = event.target as HTMLInputElement;
    form.document = target.files?.[0] ?? null;
}

function submit() {
    form.transform((data) => ({
        ...data,
        sort_order: Number(data.sort_order),
        _method: 'put',
    })).post(`/admin/projects/${props.project.id}`, {
        forceFormData: true,
    });
}
</script>

<template>
    <Head title="Edit Project" />

    <div class="mx-auto flex w-full max-w-5xl flex-col gap-6 p-4 md:p-6">
        <div>
            <Link
                href="/admin/projects"
                class="text-sm text-muted-foreground hover:text-foreground"
            >
                ← Back to Projects
            </Link>

            <h1 class="mt-4 text-2xl font-bold">Edit Project</h1>

            <p class="mt-1 text-sm text-muted-foreground">
                Update the information and files for this project.
            </p>
        </div>

        <form
            @submit.prevent="submit"
            class="space-y-6 rounded-xl border border-sidebar-border bg-card p-6 shadow-sm"
        >
            <div>
                <FormKit
                    type="text"
                    name="title"
                    label="Project Title"
                    validation="required|length:1,255"
                    validation-visibility="blur"
                    :validation-messages="{
                        required: 'Project Title is required.',
                    }"
                    :classes="textFieldClasses"
                    v-model="form.title"
                />

                <p v-if="form.errors.title" class="mt-1 text-sm text-red-500">
                    {{ form.errors.title }}
                </p>
            </div>

            <div>
                <FormKit
                    type="textarea"
                    name="description"
                    label="Project Description"
                    validation="required"
                    validation-visibility="blur"
                    :validation-messages="{
                        required: 'Project Description is required.',
                    }"
                    :classes="textareaFieldClasses"
                    v-model="form.description"
                />

                <p
                    v-if="form.errors.description"
                    class="mt-1 text-sm text-red-500"
                >
                    {{ form.errors.description }}
                </p>
            </div>

            <div>
                <FormKit
                    type="text"
                    name="technologies"
                    label="Technologies Used"
                    placeholder="HTML, CSS, JavaScript, Laravel"
                    :classes="textFieldClasses"
                    v-model="form.technologies"
                />

                <p
                    v-if="form.errors.technologies"
                    class="mt-1 text-sm text-red-500"
                >
                    {{ form.errors.technologies }}
                </p>
            </div>

            <div class="space-y-3">
                <div>
                    <label class="block text-sm font-medium">
                        Current Project Image
                    </label>

                    <div v-if="project.image_path" class="mt-2">
                        <img
                            :src="`/storage/${project.image_path}`"
                            alt="Current project image"
                            class="max-h-48 w-auto rounded-lg border border-sidebar-border object-contain"
                        />
                    </div>

                    <p v-else class="mt-2 text-sm text-muted-foreground">
                        No image uploaded.
                    </p>
                </div>

                <div>
                    <label for="image" class="block text-sm font-medium">
                        Replace Image (Optional)
                    </label>

                    <input
                        id="image"
                        type="file"
                        accept="image/*"
                        @change="handleImageChange"
                        class="mt-2 block w-full rounded-lg border border-input bg-background p-2 text-sm file:mr-3 file:rounded-md file:border-0 file:bg-muted file:px-3 file:py-1.5 file:text-sm file:font-medium"
                    />

                    <p class="mt-1 text-xs text-muted-foreground">
                        Leave empty to keep the current image. Maximum: 3 MB.
                    </p>

                    <p
                        v-if="form.errors.image"
                        class="mt-1 text-sm text-red-500"
                    >
                        {{ form.errors.image }}
                    </p>
                </div>
            </div>

            <div class="space-y-3">
                <div>
                    <label class="block text-sm font-medium">
                        Current Project Document
                    </label>

                    <div v-if="project.document_path" class="mt-2">
                        <a
                            :href="`/storage/${project.document_path}`"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 text-sm font-medium text-primary underline underline-offset-4 hover:opacity-80"
                        >
                            View Current PDF
                        </a>
                    </div>

                    <p v-else class="mt-2 text-sm text-muted-foreground">
                        No document uploaded.
                    </p>
                </div>

                <div>
                    <label for="document" class="block text-sm font-medium">
                        Replace Document (PDF)
                    </label>

                    <input
                        id="document"
                        type="file"
                        accept=".pdf,application/pdf"
                        @change="handleDocumentChange"
                        class="mt-2 block w-full rounded-lg border border-input bg-background p-2 text-sm file:mr-3 file:rounded-md file:border-0 file:bg-muted file:px-3 file:py-1.5 file:text-sm file:font-medium"
                    />

                    <p class="mt-1 text-xs text-muted-foreground">
                        Leave empty to keep the current document. Maximum: 10
                        MB.
                    </p>

                    <p
                        v-if="form.errors.document"
                        class="mt-1 text-sm text-red-500"
                    >
                        {{ form.errors.document }}
                    </p>
                </div>
            </div>

            <div>
                <FormKit
                    type="number"
                    name="sort_order"
                    label="Display Order"
                    min="0"
                    validation="min:0"
                    :classes="textFieldClasses"
                    v-model="form.sort_order"
                />

                <p
                    v-if="form.errors.sort_order"
                    class="mt-1 text-sm text-red-500"
                >
                    {{ form.errors.sort_order }}
                </p>
            </div>

            <div class="rounded-lg border border-sidebar-border p-4">
                <FormKit
                    type="checkbox"
                    name="is_published"
                    label="Publish this project on my portfolio"
                    :classes="checkboxFieldClasses"
                    v-model="form.is_published"
                />
            </div>

            <div
                class="flex flex-col-reverse gap-3 border-t border-sidebar-border pt-5 sm:flex-row sm:justify-end"
            >
                <Link
                    href="/admin/projects"
                    class="rounded-lg border border-sidebar-border px-4 py-2 text-center text-sm font-medium hover:bg-muted"
                >
                    Cancel
                </Link>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="rounded-lg bg-primary px-5 py-2 text-sm font-medium text-primary-foreground hover:opacity-90 disabled:opacity-50"
                >
                    {{ form.processing ? 'Updating...' : 'Update Project' }}
                </button>
            </div>
        </form>
    </div>
</template>
