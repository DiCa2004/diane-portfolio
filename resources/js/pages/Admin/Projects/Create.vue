<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    title: '',
    description: '',
    technologies: '',
    image: null as File | null,
    document: null as File | null,
    is_published: false,
    sort_order: 0,
});

const inputClasses = {
    outer: 'mb-5',
    label: 'mb-2 block text-sm font-medium text-foreground',
    inner: '',
    input: 'w-full rounded-lg border border-input bg-background px-3 py-2.5 text-sm outline-none focus:ring-2 focus:ring-ring',
    help: 'mt-1 text-xs text-muted-foreground',
    messages: 'mt-1',
    message: 'text-sm text-red-500',
};

const checkboxClasses = {
    outer: 'mb-5',
    wrapper: 'flex cursor-pointer items-center gap-3',
    inner: '',
    input: 'h-4 w-4 rounded border-input accent-primary',
    label: 'text-sm font-medium text-foreground',
    help: 'mt-1 text-xs text-muted-foreground',
    messages: 'mt-1',
    message: 'text-sm text-red-500',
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
    form.post('/admin/projects', {
        forceFormData: true,
    });
}
</script>

<template>
    <Head title="Add Project" />

    <div class="mx-auto flex max-w-3xl flex-col gap-6 p-4 md:p-6">
        <!-- Heading -->
        <div>
            <Link
                href="/admin/projects"
                class="text-sm text-muted-foreground hover:text-foreground"
            >
                ← Back to Projects
            </Link>

            <h1 class="mt-4 text-2xl font-bold">Add New Project</h1>

            <p class="mt-1 text-sm text-muted-foreground">
                Enter the details of the project you want to showcase.
            </p>
        </div>

        <!-- FormKit Form -->
        <FormKit
            type="form"
            :actions="false"
            @submit="submit"
            messages-class="text-sm text-red-500"
        >
            <div
                class="space-y-5 rounded-xl border border-sidebar-border bg-card p-6 shadow-sm"
            >
                <!-- Project Title -->
                <FormKit
                    v-model="form.title"
                    type="text"
                    name="title"
                    label="Project Title"
                    placeholder="Enter project title"
                    validation="required"
                    validation-visibility="blur"
                    :validation-messages="{
                        required: 'Project Title is required.',
                    }"
                    :errors="form.errors.title ? [form.errors.title] : []"
                    :classes="inputClasses"
                />

                <!-- Project Description -->
                <FormKit
                    v-model="form.description"
                    type="textarea"
                    name="description"
                    label="Project Description"
                    rows="5"
                    placeholder="Describe your project..."
                    validation="required"
                    validation-visibility="blur"
                    :validation-messages="{
                        required: 'Project Description is required.',
                    }"
                    :errors="
                        form.errors.description ? [form.errors.description] : []
                    "
                    :classes="inputClasses"
                />

                <!-- Technologies -->
                <FormKit
                    v-model="form.technologies"
                    type="text"
                    name="technologies"
                    label="Technologies Used"
                    placeholder="e.g. HTML, CSS, JavaScript, Laravel"
                    help="Separate technologies with commas."
                    :errors="
                        form.errors.technologies
                            ? [form.errors.technologies]
                            : []
                    "
                    :classes="inputClasses"
                />

                <!-- Project Image -->
                <div class="mb-5 space-y-2">
                    <label for="image" class="text-sm font-medium">
                        Project Preview Image
                    </label>

                    <input
                        id="image"
                        type="file"
                        accept="image/*"
                        @change="handleImageChange"
                        class="w-full rounded-lg border border-input bg-background p-2 text-sm"
                    />

                    <p class="text-xs text-muted-foreground">
                        Optional. Maximum file size: 3 MB.
                    </p>

                    <p v-if="form.errors.image" class="text-sm text-red-500">
                        {{ form.errors.image }}
                    </p>
                </div>

                <!-- Project PDF -->
                <div class="mb-5 space-y-2">
                    <label for="document" class="text-sm font-medium">
                        Project Document (PDF)
                    </label>

                    <input
                        id="document"
                        type="file"
                        accept=".pdf,application/pdf"
                        @change="handleDocumentChange"
                        class="w-full rounded-lg border border-input bg-background p-2 text-sm"
                    />

                    <p class="text-xs text-muted-foreground">
                        Optional. Maximum file size: 10 MB.
                    </p>

                    <p v-if="form.errors.document" class="text-sm text-red-500">
                        {{ form.errors.document }}
                    </p>
                </div>

                <!-- Display Order -->
                <FormKit
                    v-model="form.sort_order"
                    type="number"
                    name="sort_order"
                    label="Display Order"
                    :min="0"
                    number="integer"
                    validation="min:0"
                    validation-visibility="blur"
                    :errors="
                        form.errors.sort_order ? [form.errors.sort_order] : []
                    "
                    :classes="inputClasses"
                />

                <!-- Published Status -->
                <FormKit
                    v-model="form.is_published"
                    type="checkbox"
                    name="is_published"
                    label="Publish this project on my portfolio"
                    :classes="checkboxClasses"
                />

                <!-- Actions -->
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
                        class="rounded-lg bg-primary px-5 py-2 text-sm font-medium text-primary-foreground hover:opacity-90 disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        {{ form.processing ? 'Saving...' : 'Save Project' }}
                    </button>
                </div>
            </div>
        </FormKit>
    </div>
</template>
