<script setup lang="ts">
import { computed, ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

interface PortfolioProfile {
    full_name: string;
    professional_title: string | null;
    tagline: string | null;
    introduction: string | null;
    biography: string | null;
    hobbies: string | null;
    goals: string | null;
    email: string | null;
    location: string | null;
    profile_image_path: string | null;
}

const props = defineProps<{
    profile: PortfolioProfile | null;
}>();

const saved = ref(false);

const form = useForm({
    full_name: props.profile?.full_name ?? 'Diane Caryl C. Largoza',
    professional_title:
        props.profile?.professional_title ?? 'BS Information Systems Student',
    tagline: props.profile?.tagline ?? '',
    introduction: props.profile?.introduction ?? '',
    biography: props.profile?.biography ?? '',
    hobbies: props.profile?.hobbies ?? '',
    goals: props.profile?.goals ?? '',
    email: props.profile?.email ?? '',
    location:
        props.profile?.location ?? 'Caraga State University - Main Campus',
    profile_image: null as File | null,
});

const currentImageUrl = computed(() =>
    props.profile?.profile_image_path
        ? `/storage/${props.profile.profile_image_path}`
        : null,
);

const inputClasses = {
    outer: 'mb-5',
    label: 'mb-2 block text-sm font-medium text-foreground',
    inner: '',
    input: 'w-full rounded-lg border border-sidebar-border bg-background px-3 py-2.5 text-sm outline-none focus:border-primary focus:ring-2 focus:ring-primary/20',
    help: 'mt-1 text-xs text-muted-foreground',
    messages: 'mt-1',
    message: 'text-sm text-red-600',
};

const formClasses = {
    outer: 'w-full',
    form: 'space-y-6',
};

function handleImageChange(event: Event) {
    const target = event.target as HTMLInputElement;
    form.profile_image = target.files?.[0] ?? null;
}

function submit() {
    saved.value = false;

    form.transform((data) => ({
        ...data,
        _method: 'put',
    })).post('/admin/profile', {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            saved.value = true;
        },
    });
}
</script>

<template>
    <Head title="Edit Portfolio Profile" />

    <div class="mx-auto flex max-w-4xl flex-col gap-6 p-4 md:p-6">
        <!-- Heading -->
        <div>
            <Link
                href="/dashboard"
                class="text-sm text-muted-foreground hover:text-foreground"
            >
                ← Back to Dashboard
            </Link>

            <h1 class="mt-4 text-2xl font-bold tracking-tight">
                Portfolio Profile
            </h1>

            <p class="mt-1 text-sm text-muted-foreground">
                Manage the personal information displayed on your public
                portfolio.
            </p>
        </div>

        <!-- Success Message -->
        <div
            v-if="saved"
            class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm font-medium text-green-800 dark:border-green-900 dark:bg-green-950 dark:text-green-300"
        >
            Profile updated successfully!
        </div>

        <!-- FormKit Form -->
        <FormKit
            type="form"
            :actions="false"
            :classes="formClasses"
            @submit="submit"
        >
            <!-- Basic Information -->
            <section
                class="rounded-xl border border-sidebar-border bg-card shadow-sm"
            >
                <div class="border-b border-sidebar-border p-5">
                    <h2 class="font-semibold">Basic Information</h2>
                    <p class="mt-1 text-sm text-muted-foreground">
                        Your name, professional title, and introduction.
                    </p>
                </div>

                <div class="space-y-5 p-5">
                    <FormKit
                        v-model="form.full_name"
                        type="text"
                        name="full_name"
                        label="Full Name"
                        validation="required"
                        validation-visibility="blur"
                        :errors="
                            form.errors.full_name ? [form.errors.full_name] : []
                        "
                        :classes="inputClasses"
                    />

                    <FormKit
                        v-model="form.professional_title"
                        type="text"
                        name="professional_title"
                        label="Professional Title"
                        placeholder="e.g. BS Information Systems Student"
                        :errors="
                            form.errors.professional_title
                                ? [form.errors.professional_title]
                                : []
                        "
                        :classes="inputClasses"
                    />

                    <FormKit
                        v-model="form.tagline"
                        type="text"
                        name="tagline"
                        label="Tagline"
                        placeholder="Write a short personal tagline"
                        :errors="
                            form.errors.tagline ? [form.errors.tagline] : []
                        "
                        :classes="inputClasses"
                    />

                    <FormKit
                        v-model="form.introduction"
                        type="textarea"
                        name="introduction"
                        label="Introduction"
                        rows="4"
                        placeholder="Write a short introduction for your homepage."
                        :errors="
                            form.errors.introduction
                                ? [form.errors.introduction]
                                : []
                        "
                        :classes="inputClasses"
                    />
                </div>
            </section>

            <!-- About Me -->
            <section
                class="rounded-xl border border-sidebar-border bg-card shadow-sm"
            >
                <div class="border-b border-sidebar-border p-5">
                    <h2 class="font-semibold">About Me</h2>
                    <p class="mt-1 text-sm text-muted-foreground">
                        Describe yourself, your hobbies, and your goals.
                    </p>
                </div>

                <div class="space-y-5 p-5">
                    <FormKit
                        v-model="form.biography"
                        type="textarea"
                        name="biography"
                        label="Biography"
                        rows="5"
                        placeholder="Write your biography..."
                        :errors="
                            form.errors.biography ? [form.errors.biography] : []
                        "
                        :classes="inputClasses"
                    />

                    <FormKit
                        v-model="form.hobbies"
                        type="textarea"
                        name="hobbies"
                        label="Hobbies"
                        rows="4"
                        placeholder="Enter your hobbies, one per line."
                        help="Enter each hobby on a separate line."
                        :errors="
                            form.errors.hobbies ? [form.errors.hobbies] : []
                        "
                        :classes="inputClasses"
                    />

                    <FormKit
                        v-model="form.goals"
                        type="textarea"
                        name="goals"
                        label="Goals"
                        rows="4"
                        placeholder="Enter your goals, one per line."
                        help="Enter each goal on a separate line."
                        :errors="form.errors.goals ? [form.errors.goals] : []"
                        :classes="inputClasses"
                    />
                </div>
            </section>

            <!-- Contact Information -->
            <section
                class="rounded-xl border border-sidebar-border bg-card shadow-sm"
            >
                <div class="border-b border-sidebar-border p-5">
                    <h2 class="font-semibold">Contact Information</h2>
                    <p class="mt-1 text-sm text-muted-foreground">
                        Contact details displayed on your portfolio.
                    </p>
                </div>

                <div class="space-y-5 p-5">
                    <FormKit
                        v-model="form.email"
                        type="email"
                        name="email"
                        label="Email Address"
                        placeholder="your-email@example.com"
                        validation="email"
                        validation-visibility="blur"
                        :errors="form.errors.email ? [form.errors.email] : []"
                        :classes="inputClasses"
                    />

                    <FormKit
                        v-model="form.location"
                        type="text"
                        name="location"
                        label="Location / Institution"
                        placeholder="Enter your location or university"
                        :errors="
                            form.errors.location ? [form.errors.location] : []
                        "
                        :classes="inputClasses"
                    />
                </div>
            </section>

            <!-- Profile Image -->
            <section
                class="rounded-xl border border-sidebar-border bg-card shadow-sm"
            >
                <div class="border-b border-sidebar-border p-5">
                    <h2 class="font-semibold">Profile Photo</h2>
                    <p class="mt-1 text-sm text-muted-foreground">
                        Upload a photo to represent yourself on your portfolio.
                    </p>
                </div>

                <div class="space-y-4 p-5">
                    <div v-if="currentImageUrl">
                        <p class="mb-2 text-sm font-medium">
                            Current Profile Photo
                        </p>

                        <img
                            :src="currentImageUrl"
                            alt="Current profile photo"
                            class="h-32 w-32 rounded-2xl border border-sidebar-border object-cover"
                        />
                    </div>

                    <p v-else class="text-sm text-muted-foreground">
                        No profile photo uploaded.
                    </p>

                    <div>
                        <label
                            class="mb-2 block text-sm font-medium"
                            for="profile_image"
                        >
                            Upload or Replace Photo
                        </label>

                        <input
                            id="profile_image"
                            type="file"
                            accept="image/*"
                            @change="handleImageChange"
                            class="block w-full text-sm text-muted-foreground file:mr-4 file:rounded-lg file:border-0 file:bg-muted file:px-4 file:py-2 file:text-sm file:font-medium"
                        />

                        <p class="mt-1 text-xs text-muted-foreground">
                            Maximum file size: 3 MB. Leave empty to keep the
                            current photo.
                        </p>

                        <p
                            v-if="form.errors.profile_image"
                            class="mt-1 text-sm text-red-600"
                        >
                            {{ form.errors.profile_image }}
                        </p>
                    </div>
                </div>
            </section>

            <!-- Actions -->
            <div class="flex flex-col-reverse justify-end gap-3 sm:flex-row">
                <Link
                    href="/dashboard"
                    class="rounded-lg border border-sidebar-border px-5 py-2.5 text-center text-sm font-medium transition hover:bg-muted"
                >
                    Cancel
                </Link>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="rounded-lg bg-primary px-5 py-2.5 text-sm font-medium text-primary-foreground transition hover:opacity-90 disabled:cursor-not-allowed disabled:opacity-50"
                >
                    {{ form.processing ? 'Saving...' : 'Save Profile' }}
                </button>
            </div>
        </FormKit>
    </div>
</template>
