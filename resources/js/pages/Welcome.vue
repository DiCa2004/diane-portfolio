
<script setup lang="ts">
import { computed, ref } from 'vue';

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
    image_url: string | null;
}

interface PortfolioProject {
    id: number;
    title: string;
    description: string;
    technologies: string | null;
    image_url: string | null;
    document_url: string | null;
}

interface PortfolioSkill {
    id: number;
    name: string;
    description: string | null;
}

interface PortfolioExperience {
    id: number;
    category: string;
    institution: string;
    details: string;
    year: string;
}

const props = defineProps<{
    profile: PortfolioProfile;
    projects: PortfolioProject[];
    skills: PortfolioSkill[];
    experiences: PortfolioExperience[];
}>();

const isMobileMenuOpen = ref(false);

function closeMobileMenu() {
    isMobileMenuOpen.value = false;
}

const hobbies = computed(() =>
    (props.profile.hobbies ?? '')
        .split(/\r?\n/)
        .map((item) => item.trim())
        .filter(Boolean)
);

const goals = computed(() =>
    (props.profile.goals ?? '')
        .split(/\r?\n/)
        .map((item) => item.trim())
        .filter(Boolean)
);

const initials = computed(() =>
    props.profile.full_name
        .split(' ')
        .filter(Boolean)
        .slice(0, 2)
        .map((part) => part[0])
        .join('')
        .toUpperCase()
);
</script>

<template>
    <div class="min-h-screen w-full overflow-x-clip bg-[#faf9fc] text-gray-800">

        <!-- Navigation -->
        <header class="sticky top-0 z-50 border-b border-purple-100 bg-white/95 shadow-sm backdrop-blur">
            <nav class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-4 py-3 sm:px-6 lg:px-8">

                <!-- Portfolio Name -->
                <a
                    href="#home"
                    @click="closeMobileMenu"
                    class="min-w-0 max-w-[75%] truncate text-base font-bold text-purple-700 transition hover:text-purple-900 sm:text-lg"
                >
                    {{ profile.full_name }}
                </a>

                <!-- Desktop Navigation -->
                <div class="hidden items-center gap-4 text-sm font-medium text-gray-600 lg:flex xl:gap-7">
                    <a href="#about" class="transition hover:text-purple-700">About</a>
                    <a href="#skills" class="transition hover:text-purple-700">Skills</a>
                    <a href="#projects" class="transition hover:text-purple-700">Projects</a>
                    <a href="#education" class="transition hover:text-purple-700">Education</a>
                    <a href="#contact" class="transition hover:text-purple-700">Contact</a>
                </div>

                <!-- Mobile Menu Button -->
                <button
                    type="button"
                    @click="isMobileMenuOpen = !isMobileMenuOpen"
                    :aria-expanded="isMobileMenuOpen"
                    aria-controls="mobile-navigation"
                    :aria-label="isMobileMenuOpen ? 'Close navigation menu' : 'Open navigation menu'"
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-purple-200 text-2xl font-semibold text-purple-700 transition hover:bg-purple-50 lg:hidden"
                >
                    <span aria-hidden="true">
                        {{ isMobileMenuOpen ? '✕' : '☰' }}
                    </span>
                </button>
            </nav>

            <!-- Mobile Navigation -->
            <div
                v-if="isMobileMenuOpen"
                id="mobile-navigation"
                class="border-t border-purple-100 bg-white px-5 py-3 shadow-lg lg:hidden"
            >
                <p class="mb-2 px-4 text-xs font-semibold tracking-widest text-purple-500 uppercase">
                    Navigation
                </p>

                <div class="flex flex-col gap-1">
                    <a
                        href="#home"
                        @click="closeMobileMenu"
                        class="rounded-lg px-4 py-3 text-sm font-medium text-gray-700 transition hover:bg-purple-50 hover:text-purple-700"
                    >
                        Home
                    </a>

                    <a
                        href="#about"
                        @click="closeMobileMenu"
                        class="rounded-lg px-4 py-3 text-sm font-medium text-gray-700 transition hover:bg-purple-50 hover:text-purple-700"
                    >
                        About
                    </a>

                    <a
                        href="#skills"
                        @click="closeMobileMenu"
                        class="rounded-lg px-4 py-3 text-sm font-medium text-gray-700 transition hover:bg-purple-50 hover:text-purple-700"
                    >
                        Skills
                    </a>

                    <a
                        href="#projects"
                        @click="closeMobileMenu"
                        class="rounded-lg px-4 py-3 text-sm font-medium text-gray-700 transition hover:bg-purple-50 hover:text-purple-700"
                    >
                        Projects
                    </a>

                    <a
                        href="#education"
                        @click="closeMobileMenu"
                        class="rounded-lg px-4 py-3 text-sm font-medium text-gray-700 transition hover:bg-purple-50 hover:text-purple-700"
                    >
                        Education
                    </a>

                    <a
                        href="#contact"
                        @click="closeMobileMenu"
                        class="rounded-lg px-4 py-3 text-sm font-medium text-gray-700 transition hover:bg-purple-50 hover:text-purple-700"
                    >
                        Contact
                    </a>
                </div>
            </div>
        </header>

        <main>

            <!-- Hero / Home -->
            <section
                id="home"
                class="scroll-mt-24 flex min-h-[calc(100svh-4rem)] items-center px-4 py-8 sm:px-6 sm:py-10 lg:px-8 lg:py-12"
            >
                <div class="mx-auto grid w-full max-w-6xl items-center gap-8 lg:grid-cols-2 lg:gap-12">

                    <!-- Introduction -->
                    <div class="min-w-0">
                        <span class="inline-block rounded-full bg-purple-100 px-4 py-2 text-xs font-semibold text-purple-700 sm:text-sm">
                            {{ profile.professional_title || 'Information Systems Student' }}
                        </span>

                        <h1 class="mt-5 break-words text-3xl leading-tight font-bold tracking-tight text-gray-900 sm:text-4xl lg:text-5xl xl:text-6xl">
                            Hi, I'm
                            <span class="text-purple-700">{{ profile.full_name }}</span>
                        </h1>

                        <p class="mt-4 max-w-xl text-base leading-relaxed text-gray-600 sm:text-lg">
                            {{ profile.introduction || 'Welcome to my personal portfolio. Explore my skills, projects, and educational background.' }}
                        </p>

                        <p v-if="profile.tagline" class="mt-3 text-sm font-medium leading-relaxed text-purple-700">
                            {{ profile.tagline }}
                        </p>

                        <div class="mt-6 flex flex-wrap gap-3">
                            <a
                                href="#projects"
                                class="rounded-full bg-purple-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-purple-800 sm:px-6"
                            >
                                View My Projects
                            </a>

                            <a
                                href="#about"
                                class="rounded-full border border-purple-300 px-5 py-3 text-sm font-semibold text-purple-700 transition hover:bg-purple-50 sm:px-6"
                            >
                                More About Me
                            </a>
                        </div>
                    </div>

                    <!-- Profile Image -->
                    <div class="flex justify-center lg:justify-end">
                        <div class="flex h-56 w-56 shrink-0 items-center justify-center overflow-hidden rounded-full border-8 border-purple-100 bg-purple-200 shadow-xl sm:h-64 sm:w-64 lg:h-80 lg:w-80 xl:h-96 xl:w-96">
                            <img
                                v-if="profile.image_url"
                                :src="profile.image_url"
                                :alt="profile.full_name"
                                class="h-full w-full object-cover"
                            />

                            <span v-else class="text-6xl font-bold text-purple-700 sm:text-7xl">
                                {{ initials }}
                            </span>
                        </div>
                    </div>

                </div>
            </section>

            <!-- About -->
            <section
                id="about"
                class="scroll-mt-10 bg-white px-4 py-12 sm:px-6 sm:py-16 lg:px-8 lg:py-20"
            >
                <div class="mx-auto max-w-5xl">

                    <div class="mb-8 text-center sm:mb-10">
                        <p class="text-xs font-semibold tracking-widest text-purple-600 uppercase sm:text-sm">
                            Get to know me
                        </p>

                        <h2 class="mt-2 text-2xl font-bold text-gray-900 sm:text-3xl lg:text-4xl">
                            About Me
                        </h2>
                    </div>

                    <div class="rounded-2xl border border-purple-100 bg-[#faf9fc] p-5 sm:rounded-3xl sm:p-8 lg:p-10">
                        <p class="text-base leading-7 text-gray-600 sm:text-lg sm:leading-8">
                            {{ profile.biography || profile.introduction || 'My personal biography will appear here.' }}
                        </p>

                        <p v-if="profile.location" class="mt-5 text-sm font-medium text-purple-700">
                            <span class="mr-2">Location:</span>{{ profile.location }}
                        </p>
                    </div>

                    <div class="mt-6 grid gap-5 md:grid-cols-2 lg:mt-8 lg:gap-6">

                        <!-- Hobbies -->
                        <div class="rounded-2xl border border-purple-100 bg-white p-5 shadow-sm sm:p-7">
                            <h3 class="mb-4 text-lg font-bold text-purple-700 sm:text-xl">
                                My Hobbies
                            </h3>

                            <ul v-if="hobbies.length" class="space-y-3 text-sm leading-relaxed text-gray-600 sm:text-base">
                                <li
                                    v-for="(hobby, index) in hobbies"
                                    :key="index"
                                    class="flex gap-3"
                                >
                                    <span class="text-purple-600">✦</span>
                                    <span>{{ hobby }}</span>
                                </li>
                            </ul>

                            <p v-else class="text-sm text-gray-500">
                                No hobbies have been added yet.
                            </p>
                        </div>

                        <!-- Goals -->
                        <div class="rounded-2xl border border-purple-100 bg-white p-5 shadow-sm sm:p-7">
                            <h3 class="mb-4 text-lg font-bold text-purple-700 sm:text-xl">
                                My Goals
                            </h3>

                            <ul v-if="goals.length" class="space-y-3 text-sm leading-relaxed text-gray-600 sm:text-base">
                                <li
                                    v-for="(goal, index) in goals"
                                    :key="index"
                                    class="flex gap-3"
                                >
                                    <span class="text-purple-600">✦</span>
                                    <span>{{ goal }}</span>
                                </li>
                            </ul>

                            <p v-else class="text-sm text-gray-500">
                                No goals have been added yet.
                            </p>
                        </div>

                    </div>
                </div>
            </section>

            <!-- Skills -->
            <section
                id="skills"
                class="scroll-mt-10 px-4 py-12 sm:px-6 sm:py-16 lg:px-8 lg:py-20"
            >
                <div class="mx-auto max-w-6xl">

                    <div class="mb-8 text-center sm:mb-10">
                        <p class="text-xs font-semibold tracking-widest text-purple-600 uppercase sm:text-sm">
                            What I can do
                        </p>

                        <h2 class="mt-2 text-2xl font-bold text-gray-900 sm:text-3xl lg:text-4xl">
                            My Skills
                        </h2>
                    </div>

                    <div
                        v-if="skills.length"
                        class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 lg:gap-5"
                    >
                        <article
                            v-for="skill in skills"
                            :key="skill.id"
                            class="min-w-0 rounded-2xl border border-purple-100 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md sm:p-6"
                        >
                            <div class="mb-3 flex h-11 w-11 items-center justify-center rounded-xl bg-purple-100 text-xl text-purple-700">
                                ✦
                            </div>

                            <h3 class="break-words text-lg font-bold text-gray-900 sm:text-xl">
                                {{ skill.name }}
                            </h3>

                            <p
                                v-if="skill.description"
                                class="mt-2 break-words text-sm leading-relaxed text-gray-600"
                            >
                                {{ skill.description }}
                            </p>
                        </article>
                    </div>

                    <p v-else class="text-center text-sm text-gray-500">
                        Skills will be displayed here once they are added.
                    </p>

                </div>
            </section>

            <!-- Projects -->
            <section
                id="projects"
                class="scroll-mt-10 bg-white px-4 py-10 sm:px-6 sm:py-14 lg:px-8 lg:py-16"
            >
                <div class="mx-auto max-w-6xl">

                    <div class="mb-7 text-center sm:mb-8">
                        <p class="text-xs font-semibold tracking-widest text-purple-600 uppercase sm:text-sm">
                            My work
                        </p>

                        <h2 class="mt-2 text-2xl font-bold text-gray-900 sm:text-3xl lg:text-4xl">
                            Featured Projects
                        </h2>

                        <p class="mx-auto mt-2 max-w-xl text-sm leading-relaxed text-gray-600 sm:text-base">
                            A collection of projects and experiences from my learning journey.
                        </p>
                    </div>

                    <div
                        v-if="projects.length"
                        class="grid grid-cols-1 gap-5 sm:gap-6"
                        :class="
                            projects.length === 1
                                ? 'mx-auto max-w-2xl'
                                : projects.length === 2
                                    ? 'sm:grid-cols-2'
                                    : 'sm:grid-cols-2 lg:grid-cols-3'
                        "
                    >
                        <article
                            v-for="project in projects"
                            :key="project.id"
                            class="min-w-0 overflow-hidden rounded-2xl border border-purple-100 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg"
                        >
                            <div class="flex h-48 items-center justify-center overflow-hidden bg-purple-100 sm:h-52">
                                <img
                                    v-if="project.image_url"
                                    :src="project.image_url"
                                    :alt="project.title"
                                    class="h-full w-full object-cover"
                                />

                                <span v-else class="text-5xl text-purple-400">
                                    ✦
                                </span>
                            </div>

                            <div class="p-5 sm:p-6">
                                <h3 class="break-words text-lg font-bold text-gray-900 sm:text-xl">
                                    {{ project.title }}
                                </h3>

                                <p class="mt-2 break-words text-sm leading-relaxed text-gray-600">
                                    {{ project.description }}
                                </p>

                                <p
                                    v-if="project.technologies"
                                    class="mt-3 break-words text-sm text-purple-700"
                                >
                                    <span class="font-semibold">Technologies:</span>
                                    {{ project.technologies }}
                                </p>

                                <a
                                    v-if="project.document_url"
                                    :href="project.document_url"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="mt-4 inline-block text-sm font-semibold text-purple-700 transition hover:text-purple-900"
                                >
                                    View Project Document →
                                </a>
                            </div>
                        </article>
                    </div>

                    <p v-else class="text-center text-sm text-gray-500">
                        Published projects will appear here.
                    </p>

                </div>
            </section>

            <!-- Education and Experience -->
            <section
                id="education"
                class="scroll-mt-10 px-4 py-12 sm:px-6 sm:py-16 lg:px-8 lg:py-20"
            >
                <div class="mx-auto max-w-5xl">

                    <div class="mb-8 text-center sm:mb-10">
                        <p class="text-xs font-semibold tracking-widest text-purple-600 uppercase sm:text-sm">
                            My background
                        </p>

                        <h2 class="mt-2 text-2xl font-bold text-gray-900 sm:text-3xl lg:text-4xl">
                            Education & Experience
                        </h2>
                    </div>

                    <div v-if="experiences.length" class="space-y-4">
                        <article
                            v-for="experience in experiences"
                            :key="experience.id"
                            class="min-w-0 rounded-2xl border border-purple-100 bg-white p-5 shadow-sm sm:p-7"
                        >
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <span class="rounded-full bg-purple-100 px-4 py-1.5 text-xs font-semibold text-purple-700 sm:text-sm">
                                    {{ experience.category }}
                                </span>

                                <span class="text-xs font-medium text-gray-500 sm:text-sm">
                                    {{ experience.year }}
                                </span>
                            </div>

                            <h3 class="mt-4 break-words text-lg font-bold text-gray-900 sm:text-xl">
                                {{ experience.institution }}
                            </h3>

                            <p class="mt-2 break-words text-sm leading-relaxed text-gray-600 sm:text-base">
                                {{ experience.details }}
                            </p>
                        </article>
                    </div>

                    <p v-else class="text-center text-sm text-gray-500">
                        Education and experience records will appear here.
                    </p>

                </div>
            </section>

            <!-- Contact -->
            <section
                id="contact"
                class="scroll-mt-10 bg-purple-800 px-4 py-12 text-white sm:px-6 sm:py-16 lg:px-8 lg:py-20"
            >
                <div class="mx-auto max-w-3xl text-center">

                    <p class="text-xs font-semibold tracking-widest text-purple-200 uppercase sm:text-sm">
                        Get in touch
                    </p>

                    <h2 class="mt-3 text-2xl font-bold sm:text-3xl lg:text-4xl">
                        Let's Connect!
                    </h2>

                    <p class="mx-auto mt-4 max-w-xl text-sm leading-relaxed text-purple-100 sm:text-base">
                        Thank you for visiting my portfolio. Feel free to reach out if you would like to connect.
                    </p>

                    <a
                        v-if="profile.email"
                        :href="`mailto:${profile.email}`"
                        class="mt-6 inline-block rounded-full bg-white px-7 py-3 text-sm font-semibold text-purple-800 transition hover:bg-purple-100"
                    >
                        Contact Me
                    </a>

                    <p v-if="profile.email" class="mt-4 break-all text-sm text-purple-200">
                        {{ profile.email }}
                    </p>

                </div>
            </section>

        </main>

        <!-- Footer -->
        <footer class="bg-[#211536] px-4 py-5 text-center text-xs text-purple-200 sm:px-6 sm:py-6 sm:text-sm">
            <p>
                © {{ new Date().getFullYear() }} {{ profile.full_name }}. All rights reserved.
            </p>

            <a href="#home" class="mt-2 inline-block transition hover:text-white">
                Back to Top ↑
            </a>
        </footer>

    </div>
</template>
