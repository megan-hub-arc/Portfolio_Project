<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { computed } from 'vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { useInbox } from '@/composables/useInbox';
import type { Message } from '@/types/message';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Inbox', href: '/messages' }],
    },
});

const props = defineProps<{ messages: Message[] }>();

const { messages, busyId, error, markRead } = useInbox(props.messages);

const unreadCount = computed(
    () => messages.value.filter((item) => item.read_at === null).length,
);

const formatDate = (value: string) =>
    new Date(value).toLocaleString('en-PH', {
        dateStyle: 'medium',
        timeStyle: 'short',
    });
</script>

<template>
    <Head title="Inbox" />
    <section class="w-full max-w-4xl space-y-4 p-4 sm:p-6">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h1 class="text-2xl font-semibold tracking-tight">Inbox</h1>
            <p class="text-sm text-muted-foreground">
                {{ unreadCount }} unread of {{ messages.length }}
            </p>
        </div>

        <p v-if="error" role="alert" class="text-sm text-destructive">
            {{ error }}
        </p>

        <p
            v-if="messages.length === 0"
            class="rounded-xl border border-dashed p-10 text-center text-muted-foreground"
        >
            No messages yet. Messages sent from the Contact form on your public
            portfolio appear here.
        </p>

        <ul v-else class="space-y-3">
            <li
                v-for="item in messages"
                :key="item.id"
                class="space-y-2 rounded-xl border p-4"
                :class="item.read_at === null ? 'bg-accent/40' : 'bg-card'"
            >
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <div class="min-w-0">
                        <p class="font-semibold">
                            {{ item.name }}
                            <Badge v-if="item.read_at === null" class="ml-2">
                                New
                            </Badge>
                        </p>
                        <a
                            :href="`mailto:${item.email}`"
                            class="text-sm text-muted-foreground underline"
                        >
                            {{ item.email }}
                        </a>
                    </div>
                    <p class="text-xs text-muted-foreground">
                        {{ formatDate(item.created_at) }}
                    </p>
                </div>

                <p class="break-words whitespace-pre-line">
                    {{ item.message }}
                </p>

                <Button
                    v-if="item.read_at === null"
                    size="sm"
                    variant="outline"
                    :disabled="busyId !== null"
                    @click="markRead(item)"
                >
                    Mark as read
                </Button>
                <p v-else class="text-xs text-muted-foreground">
                    Read {{ formatDate(item.read_at) }}
                </p>
            </li>
        </ul>
    </section>
</template>
