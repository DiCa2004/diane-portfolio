<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { reset, type FormKitNode } from '@formkit/core';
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
    sort_order: number;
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
const currentYear = new Date().getFullYear();
const contactLocation = 'Antongalon, Butuan City';

const contactStatus = ref('');
const isSendingContactMessage = ref(false);

interface ContactFormData {
    name: string;
    email: string;
    message: string;
}

function sendContactMessage(
    formData: ContactFormData,
    node: FormKitNode,
): Promise<void> {
    const name = formData.name.trim();
    const email = formData.email.trim();
    const message = formData.message.trim();

    if (!name || !email || !message || isSendingContactMessage.value) {
        return Promise.resolve();
    }

    contactStatus.value = '';
    isSendingContactMessage.value = true;

    return new Promise((resolve) => {
        router.post(
            '/contact',
            {
                name,
                email,
                message,
            },
            {
                preserveScroll: true,

                onSuccess: () => {
                    reset('contactForm');
                    contactStatus.value =
                        'Your message has been submitted successfully!';
                },

                onError: (errors) => {
                    const fieldErrors: Record<string, string[]> = {};

                    for (const field of ['name', 'email', 'message'] as const) {
                        if (typeof errors[field] === 'string') {
                            fieldErrors[field] = [errors[field]];
                        }
                    }

                    if (Object.keys(fieldErrors).length > 0) {
                        node.setErrors([], fieldErrors);
                    } else {
                        node.setErrors([
                            'Unable to submit your message. Please try again.',
                        ]);
                    }
                },

                onFinish: () => {
                    isSendingContactMessage.value = false;
                    resolve();
                },
            },
        );
    });
}

function closeMobileMenu() {
    isMobileMenuOpen.value = false;
}

const hobbies = computed(() =>
    (props.profile.hobbies ?? '')
        .split(/\r?\n/)
        .map((item) => item.trim())
        .filter(Boolean),
);

const goals = computed(() =>
    (props.profile.goals ?? '')
        .split(/\r?\n/)
        .map((item) => item.trim())
        .filter(Boolean),
);

const initials = computed(() =>
    props.profile.full_name
        .split(' ')
        .filter(Boolean)
        .slice(0, 2)
        .map((part) => part[0])
        .join('')
        .toUpperCase(),
);

function technologyList(technologies: string | null): string[] {
    return (technologies ?? '')
        .split(',')
        .map((item) => item.trim())
        .filter(Boolean);
}
</script>

<template>
    <div
        class="min-h-screen w-full overflow-x-clip bg-[#f7f2ff] text-[#25183d] selection:bg-violet-200 selection:text-violet-950"
    >
        <!-- NAVIGATION -->
        <header
            class="sticky top-0 z-50 w-full border-b border-white/60 bg-white/80 px-4 py-3 shadow-sm backdrop-blur-xl sm:px-6 lg:px-8"
        >
            <nav
                class="mx-auto flex w-full max-w-7xl items-center justify-between gap-3"
            >
                <!-- Logo -->
                <a
                    href="#home"
                    @click="closeMobileMenu"
                    class="flex shrink-0 items-center gap-2"
                >
                    <span class="text-3xl font-black text-violet-700">✦</span>
                    <span
                        class="text-xl font-black tracking-tight text-[#25183d]"
                        >DCL.PORTFOLIO</span
                    >
                </a>

                <!-- Desktop Navigation -->
                <div
                    class="hidden items-center gap-1 rounded-full border border-violet-100 bg-white/70 p-1.5 shadow-sm lg:flex"
                >
                    <a
                        href="#home"
                        class="rounded-full bg-gradient-to-r from-violet-700 to-purple-600 px-5 py-2.5 text-sm font-bold text-white shadow-md"
                    >
                        Home
                    </a>

                    <a
                        href="#about"
                        class="rounded-full px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-violet-100 hover:text-violet-800"
                    >
                        About
                    </a>

                    <a
                        href="#skills"
                        class="rounded-full px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-violet-100 hover:text-violet-800"
                    >
                        Skills
                    </a>

                    <a
                        href="#projects"
                        class="rounded-full px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-violet-100 hover:text-violet-800"
                    >
                        Projects
                    </a>

                    <a
                        href="#education"
                        class="rounded-full px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-violet-100 hover:text-violet-800"
                    >
                        Education
                    </a>

                    <a
                        href="#contact"
                        class="rounded-full px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-violet-100 hover:text-violet-800"
                    >
                        Contact
                    </a>
                </div>

                <!-- Connect Button -->
                <a
                    :href="
                        profile.email ? `mailto:${profile.email}` : '#contact'
                    "
                    class="hidden shrink-0 items-center gap-2 rounded-full bg-gradient-to-r from-violet-700 to-purple-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-violet-300/40 transition hover:-translate-y-0.5 lg:inline-flex"
                >
                    <svg
                        class="h-4 w-4 text-white"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        <path d="m22 2-7 20-4-9-9-4Z" />
                        <path d="M22 2 11 13" />
                    </svg>
                    Let's Connect →
                </a>

                <!-- Mobile Menu Button -->
                <button
                    type="button"
                    @click="isMobileMenuOpen = !isMobileMenuOpen"
                    :aria-expanded="isMobileMenuOpen"
                    aria-controls="mobile-navigation"
                    :aria-label="isMobileMenuOpen ? 'Close menu' : 'Open menu'"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-violet-200 bg-white text-xl text-violet-700 lg:hidden"
                >
                    {{ isMobileMenuOpen ? '×' : '☰' }}
                </button>
            </nav>

            <!-- Mobile Navigation -->
            <div
                v-if="isMobileMenuOpen"
                id="mobile-navigation"
                class="mx-auto mt-3 w-full max-w-7xl rounded-2xl border border-violet-100 bg-white p-3 shadow-xl lg:hidden"
            >
                <div class="flex flex-col gap-1">
                    <a
                        v-for="item in [
                            { label: 'Home', href: '#home' },
                            { label: 'About', href: '#about' },
                            { label: 'Skills', href: '#skills' },
                            { label: 'Projects', href: '#projects' },
                            { label: 'Education', href: '#education' },
                            { label: 'Contact', href: '#contact' },
                        ]"
                        :key="item.href"
                        :href="item.href"
                        @click="closeMobileMenu"
                        class="rounded-xl px-4 py-3 text-sm font-semibold text-violet-900 transition hover:bg-violet-50"
                    >
                        {{ item.label }}
                    </a>
                </div>
            </div>
        </header>

        <main class="w-full">
            <!-- 01. HOME -->
            <section
                id="home"
                class="relative isolate w-full scroll-mt-20 overflow-hidden bg-[radial-gradient(ellipse_at_10%_15%,rgba(216,188,255,0.8),transparent_43%),radial-gradient(ellipse_at_90%_55%,rgba(224,197,255,0.8),transparent_42%),linear-gradient(135deg,#fbf9ff,#f0e5ff_55%,#faf5ff)]"
            >
                <!-- Decorative Background -->
                <div
                    class="pointer-events-none absolute top-20 -left-24 h-80 w-80 rounded-full border border-violet-300/50"
                ></div>
                <div
                    class="pointer-events-none absolute top-32 -left-12 h-56 w-56 rounded-full border border-violet-300/40"
                ></div>
                <div
                    class="pointer-events-none absolute top-10 right-0 h-80 w-80 rounded-full bg-violet-300/20 blur-3xl"
                ></div>
                <div
                    class="pointer-events-none absolute top-[45%] left-[45%] text-5xl text-violet-400/60"
                >
                    ✦
                </div>
                <div
                    class="pointer-events-none absolute top-[18%] right-[7%] text-4xl text-violet-400/70"
                >
                    ✧
                </div>

                <div
                    class="relative mx-auto grid min-h-[700px] w-full max-w-7xl items-center gap-1 px-4 py-20 sm:px-6 sm:py-24 lg:grid-cols-2 lg:gap-8 lg:px-8 lg:py-12"
                >
                    <!-- Introduction -->
                    <div class="relative z-10 max-w-2xl min-w-0">
                        <div
                            class="inline-flex max-w-full items-center gap-2 rounded-full border border-violet-200 bg-white/65 px-4 py-2 text-xs font-bold text-violet-900 shadow-sm backdrop-blur sm:text-sm"
                        >
                            <span
                                class="h-2 w-2 shrink-0 rounded-full bg-emerald-500"
                            ></span>
                            <span class="break-words">{{
                                profile.professional_title ||
                                'Information Systems Student'
                            }}</span>
                        </div>

                        <p
                            class="mt-7 text-xs font-black tracking-[0.25em] text-violet-700 uppercase"
                        >
                            Welcome to my portfolio
                        </p>

                        <h1
                            class="mt-4 text-5xl leading-[1.05] font-black tracking-[-0.05em] break-words text-[#211936] sm:text-6xl lg:text-7xl"
                        >
                            Hi, I'm
                            <span
                                class="block bg-gradient-to-r from-violet-700 via-purple-600 to-fuchsia-600 bg-clip-text pb-2 break-words text-transparent"
                            >
                                {{ profile.full_name }}
                            </span>
                        </h1>

                        <p
                            class="mt-5 max-w-xl text-base leading-8 break-words text-slate-700 sm:text-lg"
                        >
                            {{
                                profile.introduction ||
                                'Welcome to my personal portfolio. Explore my interests, skills, projects, and educational background.'
                            }}
                        </p>

                        <p
                            v-if="profile.tagline"
                            class="mt-3 max-w-lg border-l-[3px] border-violet-500 pl-4 text-sm leading-7 font-semibold text-violet-800 sm:text-base"
                        >
                            {{ profile.tagline }}
                        </p>

                        <!-- Mobile Portrait -->
                        <div
                            class="relative mx-auto mt-8 mb-2 flex w-full max-w-[350px] flex-col items-center justify-center lg:hidden"
                        >
                            <div
                                class="absolute top-[38%] right-3 h-[70%] w-[82%] -translate-y-1/2 rotate-[-9deg] rounded-[3rem] bg-gradient-to-br from-violet-500 via-purple-600 to-fuchsia-400 shadow-2xl shadow-violet-300/60"
                            ></div>

                            <div
                                class="absolute top-[8%] right-[5%] h-20 w-20 rounded-full border border-white/70 bg-white/25 backdrop-blur"
                            ></div>

                            <div
                                class="relative z-10 h-[320px] w-[min(76vw,300px)] max-w-full overflow-hidden rounded-[9rem_9rem_2rem_2rem] border-[7px] border-white/90 bg-gradient-to-br from-violet-200 to-fuchsia-100 shadow-[0_25px_65px_rgba(91,52,150,0.28)] sm:h-[380px] sm:w-[320px]"
                            >
                                <img
                                    v-if="profile.image_url"
                                    :src="profile.image_url"
                                    :alt="profile.full_name"
                                    class="h-full w-full object-cover object-center"
                                />

                                <div
                                    v-else
                                    class="flex h-full w-full items-center justify-center bg-gradient-to-br from-violet-200 to-fuchsia-200"
                                >
                                    <span
                                        class="text-8xl font-black text-violet-700"
                                        >{{ initials }}</span
                                    >
                                </div>
                            </div>

                            <div
                                class="relative z-20 -mt-5 inline-flex max-w-[90%] items-center gap-2 rounded-full border border-violet-100 bg-white/90 px-5 py-3 shadow-xl shadow-violet-200/60 backdrop-blur"
                            >
                                <span class="shrink-0 text-lg text-violet-600"
                                    >✦</span
                                >
                                <span
                                    class="text-center text-sm font-black break-words text-violet-800"
                                    >{{ profile.full_name }}</span
                                >
                            </div>

                            <span
                                class="absolute top-[22%] -left-1 z-20 text-5xl text-violet-500"
                                >✧</span
                            >
                            <span
                                class="absolute top-[18%] -right-1 z-20 flex h-12 w-12 items-center justify-center rounded-2xl border border-white bg-white/80 text-2xl text-violet-700 shadow-lg"
                                >✦</span
                            >
                        </div>

                        <!-- Action Buttons -->
                        <div class="mt-8 flex flex-wrap items-center gap-3">
                            <a
                                href="#projects"
                                class="group inline-flex items-center gap-3 rounded-full bg-gradient-to-r from-violet-700 to-purple-600 px-6 py-3.5 text-sm font-bold text-white shadow-xl shadow-violet-300/60 transition hover:-translate-y-1 hover:shadow-2xl"
                            >
                                <span class="text-xl">✦</span>
                                Explore My Work
                                <span
                                    class="transition group-hover:translate-x-1"
                                    >→</span
                                >
                            </a>

                            <a
                                href="#about"
                                class="inline-flex items-center gap-2 rounded-full border border-violet-300 bg-white/60 px-6 py-3.5 text-sm font-bold text-violet-800 backdrop-blur transition hover:-translate-y-1 hover:bg-white"
                            >
                                <svg
                                    class="h-5 w-5 shrink-0 text-violet-700"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    aria-hidden="true"
                                >
                                    <circle cx="12" cy="8" r="4" />
                                    <path d="M5 21v-2a7 7 0 0 1 14 0v2" />
                                </svg>
                                About Me
                            </a>
                        </div>
                    </div>

                    <!-- Desktop Portrait -->
                    <div
                        class="relative mx-auto hidden w-full max-w-[470px] min-w-0 flex-col items-center justify-center lg:flex lg:justify-end"
                    >
                        <div
                            class="absolute top-[38%] right-3 h-[70%] w-[82%] -translate-y-1/2 rotate-[-9deg] rounded-[3rem] bg-gradient-to-br from-violet-500 via-purple-600 to-fuchsia-400 shadow-2xl shadow-violet-300/60"
                        ></div>

                        <div
                            class="absolute top-[8%] right-[5%] h-24 w-24 rounded-full border border-white/70 bg-white/25 backdrop-blur"
                        ></div>

                        <div
                            class="relative z-10 h-[350px] w-[min(82vw,330px)] max-w-full overflow-hidden rounded-[9rem_9rem_2rem_2rem] border-[7px] border-white/90 bg-gradient-to-br from-violet-200 to-fuchsia-100 shadow-[0_25px_65px_rgba(91,52,150,0.28)] sm:h-[410px] sm:w-[350px]"
                        >
                            <img
                                v-if="profile.image_url"
                                :src="profile.image_url"
                                :alt="profile.full_name"
                                class="h-full w-full object-cover object-center"
                            />

                            <div
                                v-else
                                class="flex h-full w-full items-center justify-center bg-gradient-to-br from-violet-200 to-fuchsia-200"
                            >
                                <span
                                    class="text-8xl font-black text-violet-700"
                                    >{{ initials }}</span
                                >
                            </div>
                        </div>

                        <div
                            class="relative z-20 -mt-5 inline-flex max-w-[90%] items-center gap-2 rounded-full border border-violet-100 bg-white/90 px-5 py-3 shadow-xl shadow-violet-200/60 backdrop-blur"
                        >
                            <span class="shrink-0 text-lg text-violet-600"
                                >✦</span
                            >
                            <span
                                class="text-center text-sm font-black break-words text-violet-800"
                                >{{ profile.full_name }}</span
                            >
                        </div>

                        <span
                            class="absolute top-[22%] -left-1 z-20 text-5xl text-violet-500"
                            >✧</span
                        >
                        <span
                            class="absolute top-[18%] -right-1 z-20 flex h-14 w-14 items-center justify-center rounded-2xl border border-white bg-white/80 text-2xl text-violet-700 shadow-lg"
                            >✦</span
                        >
                    </div>
                </div>
            </section>

            <!-- 02. ABOUT -->
            <section
                id="about"
                class="w-full scroll-mt-18 bg-white px-4 py-8 sm:px-6 sm:py-10 lg:px-8"
            >
                <div class="mx-auto max-w-7xl">
                    <!-- Section Heading -->
                    <div class="mb-6 text-center">
                        <p
                            class="text-xs font-black tracking-[0.25em] text-violet-600 uppercase"
                        >
                            Get to know me
                        </p>
                        <h2
                            class="mt-2 text-4xl font-black tracking-tight text-[#211936] sm:text-5xl"
                        >
                            About <span class="text-violet-600">Me.</span>
                        </h2>
                    </div>

                    <!-- Main Layout -->
                    <div
                        class="grid items-stretch gap-4 xl:grid-cols-[1.5fr_1fr]"
                    >
                        <!-- LEFT: INTRODUCTION + WORKSPACE IMAGE -->
                        <div
                            class="grid min-w-0 overflow-hidden rounded-[1.8rem] border border-violet-100 bg-gradient-to-br from-[#f5eaff] via-[#f0e5ff] to-[#f9edff] shadow-[0_10px_30px_rgba(91,52,150,0.09)] lg:grid-cols-[1.1fr_0.9fr]"
                        >
                            <!-- Introduction Content -->
                            <div
                                class="flex min-w-0 flex-col justify-center p-5 sm:p-6 lg:p-6"
                            >
                                <!-- Heading and Icon -->
                                <div class="flex items-center gap-3">
                                    <div
                                        class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-violet-600 to-purple-700 text-white shadow-lg shadow-violet-300/50"
                                    >
                                        <svg
                                            class="h-7 w-7"
                                            viewBox="0 0 24 24"
                                            fill="currentColor"
                                            aria-hidden="true"
                                        >
                                            <circle cx="12" cy="7" r="4" />
                                            <path
                                                d="M4 21c0-4.4 3.6-8 8-8s8 3.6 8 8H4Z"
                                            />
                                        </svg>
                                    </div>

                                    <div class="min-w-0">
                                        <h3
                                            class="text-lg font-black tracking-tight text-[#29184c] sm:text-xl"
                                        >
                                            A little about who I am.
                                        </h3>
                                        <p
                                            class="mt-1 text-xs leading-5 text-[#716084] sm:text-sm"
                                        >
                                            Getting to know the person behind
                                            the projects.
                                        </p>
                                    </div>
                                </div>

                                <!-- Biography -->
                                <p
                                    class="mt-4 text-sm leading-6 break-words whitespace-pre-line text-[#493b5d] sm:text-[15px]"
                                >
                                    {{
                                        profile.biography ||
                                        profile.introduction ||
                                        'I am an Information Systems student interested in web design, technology, and creating useful digital solutions. I enjoy learning new skills and applying them through school projects.'
                                    }}
                                </p>

                                <!-- Decorative Divider -->
                                <div class="my-3 flex items-center gap-2">
                                    <div
                                        class="h-px flex-1 bg-gradient-to-r from-transparent via-violet-300 to-violet-400"
                                    ></div>
                                    <span class="text-lg text-violet-600"
                                        >✦</span
                                    >
                                    <div
                                        class="h-px flex-1 bg-gradient-to-l from-transparent via-violet-300 to-violet-400"
                                    ></div>
                                </div>

                                <!-- Four Highlight Cards -->
                                <div
                                    class="grid grid-cols-1 gap-2.5 min-[420px]:grid-cols-2"
                                >
                                    <!-- Beyond Academics -->
                                    <div
                                        class="flex min-w-0 items-start gap-2.5 rounded-xl border border-violet-200/70 bg-white/60 p-3 transition hover:bg-white/90"
                                    >
                                        <span
                                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-violet-100 text-violet-700"
                                        >
                                            <svg
                                                class="h-5 w-5"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="2"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                aria-hidden="true"
                                            >
                                                <path
                                                    d="M6 12h4m-2-2v4m10-1h.01M16 9h.01"
                                                />
                                                <path
                                                    d="M5 7h14a3 3 0 0 1 2.8 4l-1.5 5a2 2 0 0 1-2.7 1.2L12 15l-5.6 2.2A2 2 0 0 1 3.7 16l-1.5-5A3 3 0 0 1 5 7Z"
                                                />
                                            </svg>
                                        </span>
                                        <div class="min-w-0">
                                            <h4
                                                class="text-xs font-black text-[#33204f] sm:text-sm"
                                            >
                                                Beyond academics
                                            </h4>
                                            <p
                                                class="mt-1 text-[11px] leading-4 text-[#746482] sm:text-xs"
                                            >
                                                Hobbies, interests, and things I
                                                enjoy.
                                            </p>
                                        </div>
                                    </div>

                                    <!-- Inspiration -->
                                    <div
                                        class="flex min-w-0 items-start gap-2.5 rounded-xl border border-violet-200/70 bg-white/60 p-3 transition hover:bg-white/90"
                                    >
                                        <span
                                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-violet-100 text-violet-700"
                                        >
                                            <svg
                                                class="h-5 w-5"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="2"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                aria-hidden="true"
                                            >
                                                <path d="M9 18h6m-5 4h4" />
                                                <path
                                                    d="M8 14a6 6 0 1 1 8 0c-.8.6-1 1.3-1 2h-6c0-.7-.2-1.4-1-2Z"
                                                />
                                            </svg>
                                        </span>
                                        <div class="min-w-0">
                                            <h4
                                                class="text-xs font-black text-[#33204f] sm:text-sm"
                                            >
                                                What inspires me
                                            </h4>
                                            <p
                                                class="mt-1 text-[11px] leading-4 text-[#746482] sm:text-xs"
                                            >
                                                Creativity, technology, and
                                                continuous learning.
                                            </p>
                                        </div>
                                    </div>

                                    <!-- Currently Exploring -->
                                    <div
                                        class="flex min-w-0 items-start gap-2.5 rounded-xl border border-violet-200/70 bg-white/60 p-3 transition hover:bg-white/90"
                                    >
                                        <span
                                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-violet-100 text-violet-700"
                                        >
                                            <svg
                                                class="h-5 w-5"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="2"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                aria-hidden="true"
                                            >
                                                <path d="m8 8-5 4 5 4" />
                                                <path d="m16 8 5 4-5 4" />
                                                <path d="m14 5-4 14" />
                                            </svg>
                                        </span>
                                        <div class="min-w-0">
                                            <h4
                                                class="text-xs font-black text-[#33204f] sm:text-sm"
                                            >
                                                Currently exploring
                                            </h4>
                                            <p
                                                class="mt-1 text-[11px] leading-4 text-[#746482] sm:text-xs"
                                            >
                                                Web development, databases, and
                                                UI/UX.
                                            </p>
                                        </div>
                                    </div>

                                    <!-- Aspirations -->
                                    <div
                                        class="flex min-w-0 items-start gap-2.5 rounded-xl border border-violet-200/70 bg-white/60 p-3 transition hover:bg-white/90"
                                    >
                                        <span
                                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-violet-100 text-violet-700"
                                        >
                                            <svg
                                                class="h-5 w-5"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="2"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                aria-hidden="true"
                                            >
                                                <circle cx="12" cy="12" r="9" />
                                                <circle cx="12" cy="12" r="5" />
                                                <circle cx="12" cy="12" r="1" />
                                            </svg>
                                        </span>
                                        <div class="min-w-0">
                                            <h4
                                                class="text-xs font-black text-[#33204f] sm:text-sm"
                                            >
                                                My aspirations
                                            </h4>
                                            <p
                                                class="mt-1 text-[11px] leading-4 text-[#746482] sm:text-xs"
                                            >
                                                Personal growth and meaningful
                                                digital solutions.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Workspace Image -->
                            <div
                                class="group relative min-h-[280px] overflow-hidden bg-[#dfc8fa] sm:min-h-[340px] lg:min-h-full"
                            >
                                <img
                                    src="/storage/projects/images/about-workspace.png"
                                    alt="Purple-themed laptop study workspace"
                                    class="absolute inset-0 h-full w-full object-cover object-center transition duration-700 group-hover:scale-105"
                                />
                            </div>
                        </div>

                        <!-- RIGHT SIDE: HOBBIES AND GOALS -->
                        <div class="flex min-w-0 flex-col gap-4">
                            <!-- Hobbies -->
                            <article
                                class="flex-1 rounded-[1.8rem] border border-violet-100 bg-white p-5 shadow-[0_8px_25px_rgba(69,38,117,0.06)] sm:p-6"
                            >
                                <div class="flex items-center gap-3">
                                    <span
                                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-violet-100 text-violet-700"
                                    >
                                        <svg
                                            class="h-6 w-6"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            aria-hidden="true"
                                        >
                                            <path
                                                d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"
                                            />
                                        </svg>
                                    </span>
                                    <h3
                                        class="text-lg font-black text-[#25183d]"
                                    >
                                        My Hobbies
                                    </h3>
                                </div>

                                <ul
                                    v-if="hobbies.length"
                                    class="mt-4 space-y-2.5"
                                >
                                    <li
                                        v-for="(hobby, index) in hobbies"
                                        :key="index"
                                        class="flex items-start gap-3 text-sm leading-5 text-slate-600"
                                    >
                                        <span
                                            class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-violet-500"
                                        ></span>
                                        <span class="break-words">{{
                                            hobby
                                        }}</span>
                                    </li>
                                </ul>

                                <p v-else class="mt-4 text-sm text-slate-500">
                                    Hobbies will appear here when added.
                                </p>
                            </article>

                            <!-- Goals -->
                            <article
                                class="flex-1 rounded-[1.8rem] border border-violet-100 bg-[#faf7ff] p-5 shadow-[0_8px_25px_rgba(69,38,117,0.06)] sm:p-6"
                            >
                                <div class="flex items-center gap-3">
                                    <span
                                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-violet-100 text-violet-700"
                                    >
                                        <svg
                                            class="h-6 w-6"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            aria-hidden="true"
                                        >
                                            <circle cx="12" cy="12" r="9" />
                                            <circle cx="12" cy="12" r="5" />
                                            <circle cx="12" cy="12" r="1" />
                                        </svg>
                                    </span>
                                    <h3
                                        class="text-lg font-black text-[#25183d]"
                                    >
                                        My Goals
                                    </h3>
                                </div>

                                <ul
                                    v-if="goals.length"
                                    class="mt-4 space-y-2.5"
                                >
                                    <li
                                        v-for="(goal, index) in goals"
                                        :key="index"
                                        class="flex items-start gap-3 text-sm leading-5 text-slate-600"
                                    >
                                        <span
                                            class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-violet-500"
                                        ></span>
                                        <span class="break-words">{{
                                            goal
                                        }}</span>
                                    </li>
                                </ul>

                                <p v-else class="mt-4 text-sm text-slate-500">
                                    Goals will appear here when added.
                                </p>
                            </article>
                        </div>
                    </div>
                </div>
            </section>

            <!-- 03. SKILLS -->
            <section
                id="skills"
                class="flex min-h-[calc(100vh-5.25rem)] w-full scroll-mt-15 flex-col justify-center bg-[#f3ecff] px-4 py-8 sm:px-6 sm:py-10 lg:px-8"
            >
                <div class="mx-auto w-full max-w-7xl">
                    <!-- Section Heading -->
                    <div
                        class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between"
                    >
                        <div>
                            <p
                                class="text-xs font-black tracking-[0.25em] text-violet-600 uppercase"
                            >
                                Tools in my toolkit
                            </p>

                            <h2
                                class="mt-3 text-4xl font-black tracking-tight text-[#211936] sm:text-5xl"
                            >
                                My <span class="text-violet-600">Skills.</span>
                            </h2>
                        </div>
                    </div>

                    <!-- Skills Cards -->
                    <div
                        v-if="skills.length"
                        class="grid min-w-0 grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3"
                    >
                        <article
                            v-for="(skill, index) in skills"
                            :key="skill.id"
                            class="group relative flex min-h-[190px] min-w-0 flex-col overflow-hidden rounded-[1.75rem] border border-violet-100 bg-[#fcfaff] p-6 shadow-[0_10px_30px_rgba(69,38,117,0.07)] transition duration-300 hover:-translate-y-1.5 hover:border-violet-200 hover:shadow-xl sm:min-h-[210px] sm:p-7"
                        >
                            <!-- Decorative Circle -->
                            <div
                                class="pointer-events-none absolute -top-9 -right-9 h-36 w-36 rounded-full bg-violet-50 transition duration-500 group-hover:scale-125 group-hover:bg-violet-100"
                            ></div>

                            <!-- Icon and Number -->
                            <div
                                class="relative flex items-center justify-between gap-3"
                            >
                                <span
                                    class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-violet-100 text-2xl font-bold text-violet-700 transition duration-300 group-hover:bg-violet-600 group-hover:text-white"
                                >
                                    {{
                                        ['⌘', '▤', '✧', '↗︎', '◇', '☆'][
                                            index % 6
                                        ]
                                    }}
                                </span>

                                <span
                                    class="text-sm font-black tracking-widest text-violet-300"
                                >
                                    {{ String(index + 1).padStart(2, '0') }}
                                </span>
                            </div>

                            <!-- Skill Name -->
                            <h3
                                class="relative mt-7 text-xl leading-tight font-black break-words text-[#24143e] sm:text-2xl"
                            >
                                {{ skill.name }}
                            </h3>

                            <!-- Skill Description -->
                            <p
                                v-if="skill.description"
                                class="relative mt-3 text-sm leading-7 break-words text-slate-500 sm:text-base"
                            >
                                {{ skill.description }}
                            </p>

                            <!-- Decorative Accent -->
                            <div class="relative mt-auto pt-6">
                                <div
                                    class="h-1.5 w-14 rounded-full bg-gradient-to-r from-violet-500 to-fuchsia-400 transition-all duration-300 group-hover:w-24"
                                ></div>
                            </div>
                        </article>
                    </div>

                    <div
                        v-else
                        class="rounded-[2rem] border border-dashed border-violet-300 bg-white/70 px-6 py-14 text-center"
                    >
                        <span class="text-4xl text-violet-400">✧</span>

                        <p class="mt-3 font-semibold text-slate-600">
                            Your skills will appear here once added.
                        </p>
                    </div>
                </div>
            </section>

            <!-- 04. PROJECTS -->
            <section
                id="projects"
                class="w-full scroll-mt-5 bg-[#211936] px-4 py-16 text-white sm:px-6 sm:py-20 lg:px-8"
            >
                <div class="mx-auto w-full max-w-7xl">
                    <div
                        class="mb-8 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between"
                    >
                        <div>
                            <p
                                class="text-xs font-black tracking-[0.25em] text-violet-300 uppercase"
                            >
                                A selection of my work
                            </p>
                            <h2
                                class="mt-3 text-4xl font-black tracking-tight sm:text-5xl"
                            >
                                Featured
                                <span class="text-violet-300">Projects.</span>
                            </h2>
                            <p
                                class="mt-3 max-w-xl text-sm leading-7 text-violet-100/70"
                            >
                                A collection of projects and experiences from my
                                learning journey.
                            </p>
                        </div>

                        <span
                            class="inline-flex w-fit items-center gap-2 rounded-full border border-white/15 bg-white/5 px-4 py-2 text-xs font-bold tracking-wider text-violet-100"
                        >
                            {{ projects.length }}
                            {{ projects.length === 1 ? 'PROJECT' : 'PROJECTS' }}
                        </span>
                    </div>

                    <div
                        v-if="projects.length"
                        class="grid min-w-0 grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3"
                    >
                        <article
                            v-for="(project, index) in projects"
                            :key="project.id"
                            class="group flex min-w-0 flex-col overflow-hidden rounded-[1.6rem] border border-white/10 bg-white/[0.06] shadow-xl transition duration-300 hover:-translate-y-1 hover:border-violet-300/40 hover:bg-white/[0.09]"
                        >
                            <div
                                class="relative h-44 w-full overflow-hidden bg-gradient-to-br from-violet-900 to-fuchsia-900 sm:h-48"
                            >
                                <img
                                    v-if="project.image_url"
                                    :src="project.image_url"
                                    :alt="project.title"
                                    class="h-full w-full object-cover transition duration-700 group-hover:scale-105"
                                />

                                <div
                                    v-else
                                    class="flex h-full items-center justify-center bg-gradient-to-br from-violet-900 to-[#24143e]"
                                >
                                    <span
                                        class="text-5xl font-black text-white/50"
                                        >{{
                                            String(index + 1).padStart(2, '0')
                                        }}</span
                                    >
                                </div>

                                <div
                                    class="absolute top-4 left-4 rounded-full border border-white/30 bg-[#211936]/70 px-3 py-1.5 text-[10px] font-black tracking-[0.18em] text-white backdrop-blur"
                                >
                                    PROJECT
                                    {{ String(index + 1).padStart(2, '0') }}
                                </div>
                            </div>

                            <div
                                class="flex min-w-0 flex-1 flex-col p-4 sm:p-5"
                            >
                                <h3
                                    class="text-lg leading-snug font-black break-words text-white sm:text-xl"
                                >
                                    {{ project.title }}
                                </h3>

                                <p
                                    class="mt-2 flex-1 text-sm leading-6 break-words whitespace-pre-line text-violet-100/70"
                                >
                                    {{ project.description }}
                                </p>

                                <div
                                    v-if="
                                        technologyList(project.technologies)
                                            .length
                                    "
                                    class="mt-4 flex flex-wrap gap-2"
                                >
                                    <span
                                        v-for="technology in technologyList(
                                            project.technologies,
                                        )"
                                        :key="technology"
                                        class="max-w-full rounded-full border border-violet-300/20 bg-violet-400/10 px-3 py-1.5 text-[11px] font-semibold break-words text-violet-200"
                                    >
                                        {{ technology }}
                                    </span>
                                </div>

                                <div
                                    v-if="project.document_url"
                                    class="mt-5 border-t border-white/10 pt-4"
                                >
                                    <a
                                        :href="project.document_url"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-2 text-sm font-bold text-white transition hover:text-violet-300"
                                    >
                                        View Project Document ↗
                                    </a>
                                </div>
                            </div>
                        </article>
                    </div>

                    <div
                        v-else
                        class="rounded-[2rem] border border-dashed border-violet-300/30 bg-white/5 px-6 py-14 text-center"
                    >
                        <span class="text-4xl text-violet-300">✦</span>
                        <p class="mt-3 font-semibold text-violet-100">
                            Published projects will appear here.
                        </p>
                    </div>
                </div>
            </section>

            <!-- 05. EDUCATION -->
            <section
                id="education"
                class="w-full scroll-mt-5 bg-white px-4 py-16 sm:px-6 sm:py-20 lg:px-8"
            >
                <div class="mx-auto w-full max-w-5xl">
                    <div class="mb-10 text-center">
                        <p
                            class="text-xs font-black tracking-[0.25em] text-violet-600 uppercase"
                        >
                            The path so far
                        </p>
                        <h2
                            class="mt-3 text-4xl font-black tracking-tight text-[#211936] sm:text-5xl"
                        >
                            Education &
                            <span class="text-violet-600">Experience.</span>
                        </h2>
                    </div>

                    <div
                        v-if="experiences.length"
                        class="relative ml-2 space-y-5 border-l-2 border-violet-200 pl-7 sm:ml-8 sm:pl-10"
                    >
                        <article
                            v-for="experience in experiences"
                            :key="experience.id"
                            class="relative min-w-0 rounded-[1.6rem] border border-violet-100 bg-[#faf8ff] p-5 shadow-[0_8px_28px_rgba(69,38,117,0.05)] transition hover:-translate-y-1 hover:shadow-lg sm:p-7"
                        >
                            <span
                                class="absolute top-8 -left-[2.42rem] h-4 w-4 rounded-full border-4 border-white bg-violet-600 shadow-[0_0_0_3px_rgba(139,92,246,0.18)] sm:-left-[3.17rem]"
                            ></span>

                            <div
                                class="flex flex-wrap items-center justify-between gap-3"
                            >
                                <span
                                    class="rounded-full bg-violet-100 px-4 py-2 text-xs font-black tracking-wide text-violet-800 uppercase"
                                >
                                    {{ experience.category }}
                                </span>

                                <span
                                    class="text-sm font-bold text-violet-700"
                                    >{{ experience.year }}</span
                                >
                            </div>

                            <h3
                                class="mt-5 text-xl font-black break-words text-[#24143e] sm:text-2xl"
                            >
                                {{ experience.institution }}
                            </h3>

                            <p
                                class="mt-2 text-sm leading-7 break-words whitespace-pre-line text-slate-600"
                            >
                                {{ experience.details }}
                            </p>
                        </article>
                    </div>

                    <p
                        v-else
                        class="rounded-2xl border border-dashed border-violet-300 bg-violet-50/60 px-6 py-12 text-center text-sm font-medium text-slate-500"
                    >
                        Education and experience records will appear here.
                    </p>
                </div>
            </section>

            <!-- 06. CONTACT -->
            <section
                id="contact"
                class="relative w-full scroll-mt-4 overflow-hidden bg-gradient-to-br from-violet-700 via-purple-700 to-[#32145e] px-4 py-14 text-white sm:px-6 sm:py-16 lg:px-8"
            >
                <!-- Decorative Background -->
                <div
                    class="pointer-events-none absolute -top-32 -right-24 h-96 w-96 rounded-full border border-white/10"
                ></div>
                <div
                    class="pointer-events-none absolute -top-16 -right-10 h-64 w-64 rounded-full border border-white/10"
                ></div>
                <div
                    class="pointer-events-none absolute -bottom-40 left-[12%] h-80 w-80 rounded-full bg-fuchsia-400/15 blur-3xl"
                ></div>

                <div
                    class="relative mx-auto grid w-full max-w-7xl items-center gap-8 rounded-[2rem] border border-white/15 bg-white/[0.07] p-6 shadow-2xl backdrop-blur-md sm:p-9 lg:grid-cols-[1.2fr_0.8fr] lg:gap-12 lg:p-12"
                >
                    <!-- Contact Introduction -->
                    <div class="min-w-0">
                        <div
                            class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-2"
                        >
                            <span
                                class="h-2 w-2 rounded-full bg-violet-200"
                            ></span>
                            <span
                                class="text-xs font-bold tracking-wider text-violet-100"
                                >LET'S CONNECT</span
                            >
                        </div>

                        <p
                            class="mt-6 text-xs font-black tracking-[0.25em] text-violet-200 uppercase"
                        >
                            Have a question or an idea?
                        </p>

                        <h2
                            class="mt-3 text-4xl leading-[1.1] font-black tracking-tight sm:text-5xl xl:text-6xl"
                        >
                            Let's Work
                            <span class="text-violet-200">Together!</span>
                        </h2>

                        <p
                            class="mt-5 max-w-xl text-sm leading-7 text-violet-100/85 sm:text-base"
                        >
                            Thank you for visiting my portfolio. Feel free to
                            send me a message for collaborations, inquiries, or
                            simply to connect.
                        </p>

                        <div
                            class="mt-7 flex items-center gap-3 text-sm font-semibold text-violet-100/80"
                        >
                            <span class="h-px w-10 bg-violet-200/60"></span>
                            I'd be happy to hear from you.
                        </div>

                        <!-- Email and Location -->
                        <div class="mt-6 grid gap-3 sm:grid-cols-2">
                            <!-- Email -->
                            <a
                                v-if="profile.email"
                                :href="`mailto:${profile.email}`"
                                class="group flex min-w-0 items-center gap-3 rounded-2xl border border-white/15 bg-white/10 p-4 transition duration-300 hover:-translate-y-1 hover:bg-white/[0.16]"
                            >
                                <span
                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white/15 text-white"
                                >
                                    <svg
                                        class="h-5 w-5"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        aria-hidden="true"
                                    >
                                        <rect
                                            x="2"
                                            y="4"
                                            width="20"
                                            height="16"
                                            rx="2"
                                        />
                                        <path d="m22 7-10 6L2 7" />
                                    </svg>
                                </span>

                                <span class="min-w-0">
                                    <span
                                        class="block text-xs font-bold tracking-wider text-violet-200"
                                        >EMAIL ADDRESS</span
                                    >
                                    <span
                                        class="mt-1 block text-xs font-semibold break-all text-white"
                                    >
                                        {{ profile.email }}
                                    </span>
                                </span>
                            </a>

                            <!-- Location -->
                            <div
                                class="flex min-w-0 items-center gap-3 rounded-2xl border border-white/15 bg-white/10 p-4"
                            >
                                <span
                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white/15 text-white"
                                >
                                    <svg
                                        class="h-5 w-5"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        aria-hidden="true"
                                    >
                                        <path
                                            d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"
                                        />
                                        <circle cx="12" cy="10" r="2.5" />
                                    </svg>
                                </span>

                                <span class="min-w-0">
                                    <span
                                        class="block text-xs font-bold tracking-wider text-violet-200"
                                        >LOCATION</span
                                    >
                                    <span
                                        class="mt-1 block text-xs font-semibold break-words text-white"
                                    >
                                        Antongalon, Butuan City
                                    </span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Form using FormKit -->
                    <FormKit
                        type="form"
                        id="contactForm"
                        :actions="false"
                        @submit="sendContactMessage"
                        :classes="{
                            form: 'min-w-0 rounded-2xl border border-white/15 bg-white/10 p-5 shadow-xl backdrop-blur-sm sm:p-7',
                        }"
                    >
                        <!-- Visitor Name -->
                        <FormKit
                            type="text"
                            name="name"
                            label="Your Name"
                            maxlength="255"
                            autocomplete="name"
                            validation="required|length:1,255"
                            validation-visibility="submit"
                            placeholder="Enter your full name"
                            :classes="{
                                outer: 'mb-5',
                                label: 'mb-3 block text-sm font-bold text-white',
                                inner: 'w-full',
                                input: 'w-full rounded-xl border border-white/20 bg-white/10 px-4 py-3.5 text-sm text-white outline-none transition placeholder:text-violet-200/60 focus:border-violet-200 focus:ring-2 focus:ring-violet-300/30',
                                messages: 'mt-2',
                                message: 'text-xs text-violet-200',
                            }"
                        />

                        <!-- Visitor Email Address -->
                        <FormKit
                            type="email"
                            name="email"
                            label="Email Address"
                            maxlength="255"
                            autocomplete="email"
                            validation="required|email|length:1,255"
                            validation-visibility="submit"
                            placeholder="Enter your email address"
                            :classes="{
                                outer: 'mb-5',
                                label: 'mb-3 block text-sm font-bold text-white',
                                inner: 'w-full',
                                input: 'w-full rounded-xl border border-white/20 bg-white/10 px-4 py-3.5 text-sm text-white outline-none transition placeholder:text-violet-200/60 focus:border-violet-200 focus:ring-2 focus:ring-violet-300/30',
                                messages: 'mt-2',
                                message: 'text-xs text-violet-200',
                            }"
                        />

                        <!-- Visitor Message -->
                        <FormKit
                            type="textarea"
                            name="message"
                            label="Your Message"
                            rows="6"
                            maxlength="2000"
                            validation="required|length:1,2000"
                            validation-visibility="submit"
                            placeholder="Write your message here..."
                            help="Please enter your inquiry or message."
                            :classes="{
                                outer: 'mb-0',
                                label: 'mb-3 block text-sm font-bold text-white',
                                inner: 'w-full',
                                input: 'w-full resize-y rounded-xl border border-white/20 bg-white/10 px-4 py-4 text-sm leading-7 text-white outline-none transition placeholder:text-violet-200/60 focus:border-violet-200 focus:ring-2 focus:ring-violet-300/30',
                                help: 'mt-2 text-xs leading-5 text-violet-200/80',
                                messages: 'mt-2',
                                message: 'text-xs text-violet-200',
                            }"
                        />

                        <!-- Submit Button -->
                        <button
                            type="submit"
                            :disabled="isSendingContactMessage"
                            class="mt-5 inline-flex w-full items-center justify-center gap-3 rounded-xl bg-white px-6 py-3.5 text-sm font-black text-violet-800 shadow-lg transition hover:-translate-y-1 hover:bg-violet-100 disabled:cursor-not-allowed disabled:opacity-50"
                        >
                            {{
                                isSendingContactMessage
                                    ? 'Sending...'
                                    : 'Submit Message'
                            }}

                            <svg
                                v-if="!isSendingContactMessage"
                                class="h-5 w-5"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <path d="m22 2-7 20-4-9-9-4Z" />
                                <path d="M22 2 11 13" />
                            </svg>
                        </button>

                        <!-- Submission Feedback -->
                        <p
                            v-if="contactStatus"
                            role="status"
                            aria-live="polite"
                            class="mt-4 text-center text-sm font-semibold text-violet-100"
                        >
                            {{ contactStatus }}
                        </p>
                    </FormKit>
                </div>
            </section>
        </main>

        <!-- FOOTER -->
        <footer
            class="w-full bg-[#191128] px-4 py-6 text-violet-200 sm:px-6 lg:px-8"
        >
            <div
                class="mx-auto flex w-full max-w-7xl flex-col items-center justify-between gap-4 text-center sm:flex-row sm:text-left"
            >
                <a
                    href="#home"
                    class="text-sm font-black tracking-tight text-white"
                >
                    DCL.<span class="ml-2 font-medium text-violet-300/80">{{
                        profile.full_name
                    }}</span>
                </a>

                <p class="text-xs text-violet-300/70">
                    © {{ currentYear }} {{ profile.full_name }}. All rights
                    reserved.
                </p>

                <a
                    href="#home"
                    class="text-xs font-semibold text-violet-300 transition hover:text-white"
                >
                    Back to top ↑
                </a>
            </div>
        </footer>
    </div>
</template>
