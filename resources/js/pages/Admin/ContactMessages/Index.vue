<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';

interface ContactMessage {
    id: number;
    name: string;
    email: string;
    message: string;
    is_read: boolean;
    created_at: string;
}

interface MessagePaginator {
    data: ContactMessage[];
    current_page: number;
    last_page: number;
    from: number | null;
    to: number | null;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
}

const props = defineProps<{
    messages: MessagePaginator;
    unreadCount: number;
}>();

function markAsRead(message: ContactMessage) {
    if (message.is_read) {
        return;
    }

    router.patch(
        `/admin/messages/${message.id}/read`,
        {},
        {
            preserveScroll: true,
        },
    );
}
</script>

<template>
    <Head title="Contact Inbox" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <!-- Page Heading -->
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Contact Inbox</h1>

            <p class="mt-1 text-sm text-muted-foreground">
                View and manage messages submitted through your public
                portfolio.
            </p>
        </div>

        <!-- Message Statistics -->
        <div class="grid gap-4 sm:grid-cols-2">
            <div
                class="rounded-xl border border-sidebar-border bg-card p-5 shadow-sm"
            >
                <p class="text-sm text-muted-foreground">Total Messages</p>

                <p class="mt-2 text-3xl font-bold">
                    {{ messages.total }}
                </p>
            </div>

            <div
                class="rounded-xl border border-sidebar-border bg-card p-5 shadow-sm"
            >
                <p class="text-sm text-muted-foreground">Unread Messages</p>

                <p class="mt-2 text-3xl font-bold">
                    {{ unreadCount }}
                </p>
            </div>
        </div>

        <!-- Messages List -->
        <section
            class="overflow-hidden rounded-xl border border-sidebar-border bg-card shadow-sm"
        >
            <div class="border-b border-sidebar-border p-5">
                <h2 class="font-semibold">Received Messages</h2>

                <p class="mt-1 text-sm text-muted-foreground">
                    Messages submitted by visitors of your portfolio.
                </p>
            </div>

            <!-- Empty State -->
            <div
                v-if="messages.data.length === 0"
                class="flex flex-col items-center px-6 py-16 text-center"
            >
                <div
                    class="mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-muted text-2xl"
                >
                    ✉
                </div>

                <h3 class="text-lg font-semibold">No messages yet</h3>

                <p class="mt-2 max-w-sm text-sm text-muted-foreground">
                    Messages submitted through your public contact form will
                    appear here.
                </p>

                <Link
                    href="/"
                    class="mt-5 rounded-lg border border-sidebar-border px-4 py-2 text-sm font-medium hover:bg-muted"
                >
                    View Public Portfolio
                </Link>
            </div>

            <!-- Message Cards -->
            <div v-else class="divide-y divide-sidebar-border">
                <article
                    v-for="message in messages.data"
                    :key="message.id"
                    class="flex flex-col gap-4 p-5"
                    :class="!message.is_read ? 'bg-primary/[0.03]' : ''"
                >
                    <div
                        class="flex flex-col justify-between gap-3 sm:flex-row sm:items-start"
                    >
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-semibold">
                                    {{ message.name }}
                                </h3>

                                <span
                                    v-if="!message.is_read"
                                    class="rounded-full bg-primary/10 px-2.5 py-1 text-xs font-medium text-primary"
                                >
                                    Unread
                                </span>

                                <span
                                    v-else
                                    class="rounded-full bg-muted px-2.5 py-1 text-xs font-medium text-muted-foreground"
                                >
                                    Read
                                </span>
                            </div>

                            <a
                                :href="`mailto:${message.email}`"
                                class="mt-1 inline-block text-sm text-primary hover:underline"
                            >
                                {{ message.email }}
                            </a>

                            <p class="mt-1 text-xs text-muted-foreground">
                                {{ message.created_at }}
                            </p>
                        </div>

                        <button
                            v-if="!message.is_read"
                            type="button"
                            @click="markAsRead(message)"
                            class="inline-flex items-center justify-center rounded-lg bg-primary px-3 py-2 text-sm font-medium text-primary-foreground transition hover:opacity-90"
                        >
                            Mark as Read
                        </button>

                        <span v-else class="text-sm text-muted-foreground">
                            Already Read
                        </span>
                    </div>

                    <!-- Message Content -->
                    <div
                        class="rounded-lg border border-sidebar-border bg-background p-4"
                    >
                        <p class="text-sm leading-relaxed whitespace-pre-wrap">
                            {{ message.message }}
                        </p>
                    </div>
                </article>
            </div>

            <!-- Pagination -->
            <div
                v-if="messages.last_page > 1"
                class="flex flex-col justify-between gap-3 border-t border-sidebar-border p-4 sm:flex-row sm:items-center"
            >
                <p class="text-sm text-muted-foreground">
                    Showing {{ messages.from }}–{{ messages.to }} of
                    {{ messages.total }} messages
                </p>

                <div class="flex items-center gap-2">
                    <Link
                        v-if="messages.prev_page_url"
                        :href="messages.prev_page_url"
                        class="rounded-lg border border-sidebar-border px-3 py-2 text-sm hover:bg-muted"
                    >
                        Previous
                    </Link>

                    <span class="px-3 text-sm text-muted-foreground">
                        Page {{ messages.current_page }} of
                        {{ messages.last_page }}
                    </span>

                    <Link
                        v-if="messages.next_page_url"
                        :href="messages.next_page_url"
                        class="rounded-lg border border-sidebar-border px-3 py-2 text-sm hover:bg-muted"
                    >
                        Next
                    </Link>
                </div>
            </div>
        </section>
    </div>
</template>
