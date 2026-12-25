import { router } from '@inertiajs/vue3';
import { ref } from 'vue';
import { requestFailure } from '@/services/http';
import { markMessageRead } from '@/services/messages';
import type { Message } from '@/types/message';

export function useInbox(initialMessages: Message[]) {
    const messages = ref([...initialMessages]);
    const busyId = ref<number | null>(null);
    const error = ref('');

    async function markRead(message: Message) {
        // Block another request while one message is being updated.
        if (busyId.value !== null) return;
        busyId.value = message.id;
        error.value = '';
        try {
            // Wait for Laravel to save before changing the list.
            const saved = await markMessageRead(message.id);
            messages.value = messages.value.map((item) =>
                item.id === saved.id ? saved : item,
            );
            // Refresh only the unread count shown in the sidebar.
            router.reload({ only: ['unreadMessages'] });
        } catch (failure) {
            error.value = requestFailure(failure).message;
        } finally {
            busyId.value = null;
        }
    }

    return { messages, busyId, error, markRead };
}
