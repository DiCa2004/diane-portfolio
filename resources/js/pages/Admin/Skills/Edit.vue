<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';

interface Skill {
    id: number;
    name: string;
    description: string | null;
    sort_order: number;
    is_visible: boolean;
}

const props = defineProps<{
    skill: Skill;
}>();

const form = useForm({
    name: props.skill.name,
    description: props.skill.description ?? '',
    sort_order: props.skill.sort_order,
    is_visible: props.skill.is_visible,
});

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
    form.put(`/admin/skills/${props.skill.id}`, {
        preserveScroll: true,
    });
}
</script>

<template>
    <Head title="Edit Skill" />

    <div class="mx-auto flex max-w-3xl flex-col gap-6 p-4 md:p-6">
        <!-- Heading -->
        <div>
            <Link
                href="/admin/skills"
                class="text-sm text-muted-foreground hover:text-foreground"
            >
                ← Back to Skills
            </Link>

            <h1 class="mt-4 text-2xl font-bold tracking-tight">Edit Skill</h1>

            <p class="mt-1 text-sm text-muted-foreground">
                Update the information and visibility of this skill.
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
                <!-- Skill Name -->
                <FormKit
                    v-model="form.name"
                    type="text"
                    name="name"
                    label="Skill Name"
                    placeholder="e.g. HTML, CSS, Canva"
                    validation="required"
                    validation-visibility="blur"
                    :errors="form.errors.name ? [form.errors.name] : []"
                    :classes="inputClasses"
                />

                <!-- Description -->
                <FormKit
                    v-model="form.description"
                    type="textarea"
                    name="description"
                    label="Description"
                    rows="4"
                    placeholder="Briefly describe this skill and how you use it."
                    :errors="
                        form.errors.description ? [form.errors.description] : []
                    "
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
                    label="Show this skill on my portfolio"
                    help="When unchecked, the skill remains saved but is hidden from public visitors."
                    :classes="checkboxClasses"
                />
            </div>

            <!-- Actions -->
            <div
                class="flex flex-col-reverse justify-end gap-3 border-t border-sidebar-border p-5 sm:flex-row"
            >
                <Link
                    href="/admin/skills"
                    class="rounded-lg border border-sidebar-border px-5 py-2.5 text-center text-sm font-medium transition hover:bg-muted"
                >
                    Cancel
                </Link>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="rounded-lg bg-primary px-5 py-2.5 text-sm font-medium text-primary-foreground transition hover:opacity-90 disabled:cursor-not-allowed disabled:opacity-50"
                >
                    {{ form.processing ? 'Updating...' : 'Update Skill' }}
                </button>
            </div>
        </FormKit>
    </div>
</template>
