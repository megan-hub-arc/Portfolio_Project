<script setup lang="ts">
import { useContactForm } from '@/composables/useContactForm';

const { formKey, errors, message, success, busy, send } = useContactForm();
</script>

<template>
    <section id="contact" class="scroll-mt-16 px-4 py-16 sm:px-6 sm:py-20">
        <div class="mx-auto max-w-xl space-y-6">
            <div class="space-y-2 text-center">
                <h2 class="text-3xl font-bold tracking-tight">Contact Me</h2>
                <p class="text-muted-foreground">
                    Send me a message and I will read it in my private inbox.
                </p>
            </div>

            <p
                v-if="success"
                role="status"
                class="rounded-md border border-green-600/40 bg-green-600/10 p-3 text-center text-sm"
            >
                {{ success }}
            </p>

            <!-- Keep these field names in sync with Laravel ContactMessageRequest. -->
            <FormKit
                :key="formKey"
                type="form"
                :input-errors="errors"
                :errors="message ? [message] : []"
                :disabled="busy"
                submit-label="Send message"
                @submit="send"
            >
                <FormKit
                    type="text"
                    name="name"
                    label="Your name"
                    validation="required|length:1,100"
                    :validation-messages="{
                        required: 'Please enter your name.',
                    }"
                    maxlength="100"
                />
                <FormKit
                    type="email"
                    name="email"
                    label="Your email"
                    validation="required|email"
                    :validation-messages="{
                        required: 'Please enter your email address.',
                        email: 'Please enter a valid email address.',
                    }"
                    maxlength="255"
                />
                <FormKit
                    type="textarea"
                    name="message"
                    label="Message"
                    validation="required|length:1,2000"
                    :validation-messages="{
                        required: 'Please write a message.',
                    }"
                    maxlength="2000"
                />
            </FormKit>
        </div>
    </section>
</template>
