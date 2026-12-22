<script setup lang="ts">
import { ref } from 'vue';
import type { Project } from '@/types/project';

defineProps<{
    projects: Project[];
    busy: boolean;
}>();

// Let the parent page handle the edit and delete actions.
defineEmits<{
    edit: [project: Project];
    remove: [project: Project];
}>();

// The project waiting for a "Yes, delete" answer.
const confirmingId = ref<number | null>(null);
</script>

<template>
    <ul class="divide-y rounded-md border">
        <!-- Use the record ID to keep each list item tied to its project. -->
        <li
            v-for="project in projects"
            :key="project.id"
            class="flex flex-wrap items-center justify-between gap-3 p-4"
        >
            <div class="min-w-0">
                <strong>{{ project.title }}</strong>
                <span class="ml-2 text-sm">({{ project.category }})</span>
                <p class="text-sm">{{ project.description }}</p>
                <p v-if="project.technologies" class="text-xs">
                    {{ project.technologies }}
                </p>
            </div>
            <div v-if="confirmingId === project.id" class="flex gap-3">
                <span class="text-sm">Delete this project?</span>
                <button
                    type="button"
                    class="underline"
                    :disabled="busy"
                    @click="
                        $emit('remove', project);
                        confirmingId = null;
                    "
                >
                    Yes, delete
                </button>
                <button
                    type="button"
                    class="underline"
                    @click="confirmingId = null"
                >
                    No
                </button>
            </div>
            <div v-else class="flex gap-3">
                <button
                    type="button"
                    class="underline"
                    :disabled="busy"
                    @click="$emit('edit', project)"
                >
                    Edit
                </button>
                <button
                    type="button"
                    class="underline"
                    :disabled="busy"
                    @click="confirmingId = project.id"
                >
                    Delete
                </button>
            </div>
        </li>
    </ul>
</template>
