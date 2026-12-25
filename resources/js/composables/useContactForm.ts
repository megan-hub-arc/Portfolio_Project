import { ref } from 'vue';
import { requestFailure } from '@/services/http';
import { sendMessage } from '@/services/messages';
import type { ContactFields } from '@/services/messages';

export function useContactForm() {
    const formKey = ref(0);
    const errors = ref<Record<string, string[]>>({});
    const message = ref('');
    const success = ref('');
    const busy = ref(false);

    async function send(values: ContactFields) {
        // Block a second submit while the first one is pending.
        if (busy.value) return;
        busy.value = true;
        errors.value = {};
        message.value = '';
        success.value = '';
        try {
            // Wait for Laravel to save before showing the thank-you note.
            success.value = await sendMessage(values);
            // Rebuild the form so the fields are empty again.
            formKey.value += 1;
        } catch (error) {
            const failure = requestFailure(error);
            errors.value = failure.fields;
            message.value = failure.message;
        } finally {
            busy.value = false;
        }
    }

    return { formKey, errors, message, success, busy, send };
}
