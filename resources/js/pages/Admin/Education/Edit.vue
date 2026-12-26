<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';

interface Experience {
    id: number;
    category: string;
    institution: string;
    details: string;
    year: string;
    sort_order: number;
    is_visible: boolean;
}

const props = defineProps<{
    experience: Experience;
}>();

const form = useForm({
    category: props.experience.category,
    institution: props.experience.institution,
    details: props.experience.details,
    year: props.experience.year,
    sort_order: props.experience.sort_order,
    is_visible: props.experience.is_visible,
});

const categoryOptions = [
    { label: 'Education', value: 'Education' },
    { label: 'Academic Project', value: 'Academic Project' },
    { label: 'Work Experience', value: 'Work Experience' },
    { label: 'Training', value: 'Training' },
    { label: 'Certification', value: 'Certification' },
    { label: 'Other', value: 'Other' },
];

const formClasses = {
    outer: 'overflow-hidden rounded-xl border border-sidebar-border bg-card shadow-sm',
    form: 'w-full',
};

const inputClasses = {
    outer: 'mb-5',
    label: 'mb-2 block text-sm font-medium text-foreground',
    inner: '',
    input: 'w-full rounded-lg border border-sidebar-border bg-background px-3 py-2.5 text-sm outline-none focus:border-primary focus:ring-2 focus:ring-primary/20',
    help: 'mt-1 text-xs text-muted-foreground',
    messages: 'mt-1',
    message: 'text-sm text-red-600',
};

const checkboxClasses = {
    outer: 'rounded-lg border border-sidebar-border p-4',
    wrapper: 'flex cursor-pointer items-start gap-3',
    inner: 'mt-1',
    input: 'h-4 w-4 rounded border-sidebar-border accent-primary',
    label: 'block text-sm font-medium text-foreground',
    help: 'mt-1 text-xs text-muted-foreground',
    messages: 'mt-1',
    message: 'text-sm text-red-600',
};

function submit() {
    form.put(`/admin/education/${props.experience.id}`, {
        preserveScroll: true,
    });
}
</script>

<template>
    <Head title="Edit Education and Experience" />

    <div class="mx-auto flex max-w-3xl flex-col gap-6 p-4 md:p-6">
        <!-- Heading -->
        <div>
            <Link
                href="/admin/education"
                class="text-sm text-muted-foreground hover:text-foreground"
            >
                ← Back to Education and Experience
            </Link>

            <h1 class="mt-4 text-2xl font-bold tracking-tight">Edit Record</h1>

            <p class="mt-1 text-sm text-muted-foreground">
                Update the information and visibility of this record.
            </p>
        </div>

        <!-- FormKit Form -->
        <FormKit
            type="form"
            :actions="false"
            :classes="formClasses"
            @submit="submit"
        >
            <div class="space-y-5 p-5 md:p-6">
                <!-- Category -->
                <FormKit
                    v-model="form.category"
                    type="select"
                    name="category"
                    label="Category"
                    :options="categoryOptions"
                    validation="required"
                    validation-visibility="blur"
                    :errors="form.errors.category ? [form.errors.category] : []"
                    :classes="inputClasses"
                />

                <!-- Institution / Activity -->
                <FormKit
                    v-model="form.institution"
                    type="text"
                    name="institution"
                    label="Institution / Activity"
                    placeholder="e.g. Caraga State University"
                    validation="required"
                    validation-visibility="blur"
                    :errors="
                        form.errors.institution ? [form.errors.institution] : []
                    "
                    :classes="inputClasses"
                />

                <!-- Details -->
                <FormKit
                    v-model="form.details"
                    type="textarea"
                    name="details"
                    label="Details"
                    rows="4"
                    placeholder="Describe your education, project, or experience."
                    validation="required"
                    validation-visibility="blur"
                    :errors="form.errors.details ? [form.errors.details] : []"
                    :classes="inputClasses"
                />

                <!-- Year -->
                <FormKit
                    v-model="form.year"
                    type="text"
                    name="year"
                    label="Year / Period"
                    placeholder="e.g. 2023–Present or 2026"
                    validation="required"
                    validation-visibility="blur"
                    :errors="form.errors.year ? [form.errors.year] : []"
                    :classes="inputClasses"
                />

                <!-- Display Order -->
                <FormKit
                    v-model="form.sort_order"
                    type="number"
                    name="sort_order"
                    label="Display Order"
                    :min="0"
                    number="integer"
                    help="Lower numbers appear first on your portfolio."
                    validation="min:0"
                    validation-visibility="blur"
                    :errors="
                        form.errors.sort_order ? [form.errors.sort_order] : []
                    "
                    :classes="inputClasses"
                />

                <!-- Visibility -->
                <FormKit
                    v-model="form.is_visible"
                    type="checkbox"
                    name="is_visible"
                    label="Show this record on my portfolio"
                    help="When unchecked, the record remains saved but is hidden from public visitors."
                    :classes="checkboxClasses"
                />
            </div>

            <!-- Actions -->
            <div
                class="flex flex-col-reverse justify-end gap-3 border-t border-sidebar-border p-5 sm:flex-row"
            >
                <Link
                    href="/admin/education"
                    class="rounded-lg border border-sidebar-border px-5 py-2.5 text-center text-sm font-medium transition hover:bg-muted"
                >
                    Cancel
                </Link>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="rounded-lg bg-primary px-5 py-2.5 text-sm font-medium text-primary-foreground transition hover:opacity-90 disabled:cursor-not-allowed disabled:opacity-50"
                >
                    {{ form.processing ? 'Updating...' : 'Update Record' }}
                </button>
            </div>
        </FormKit>
    </div>
</template>
