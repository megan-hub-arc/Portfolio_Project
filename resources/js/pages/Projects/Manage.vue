<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import ProjectList from '@/components/ProjectList.vue';
import { useProjectEditor } from '@/composables/useProjectEditor';
import type { Project } from '@/types/project';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Manage Projects', href: '/projects/manage' }],
    },
});

const props = defineProps<{ projects: Project[] }>();

const {
    projects,
    editingId,
    formKey,
    fields,
    errors,
    message,
    busy,
    edit,
    save,
    remove,
} = useProjectEditor(props.projects);
</script>

<template>
    <Head title="Manage Projects" />
    <section class="w-full max-w-5xl space-y-4 p-4 sm:p-6">
        <h1 class="text-2xl font-semibold tracking-tight">Manage Projects</h1>
        <h2 class="font-semibold">
            {{ editingId === null ? 'Add a project' : 'Edit project' }}
        </h2>

        <FormKit
            :key="formKey"
            type="form"
            :value="fields"
            :input-errors="errors"
            :errors="message ? [message] : []"
            :disabled="busy"
            :submit-label="editingId === null ? 'Add project' : 'Save changes'"
            @submit="save"
        >
            <FormKit
                type="text"
                name="title"
                label="Title"
                validation="required|length:1,255"
                :validation-messages="{
                    required: 'Please enter a project title.',
                }"
                maxlength="255"
            />
            <FormKit
                type="textarea"
                name="description"
                label="Description"
                validation="required|length:1,2000"
                :validation-messages="{
                    required: 'Please describe the project.',
                }"
            />
            <FormKit
                type="text"
                name="category"
                label="Category"
                placeholder="e.g. Web Application"
                validation="required|length:1,100"
                :validation-messages="{ required: 'Please enter a category.' }"
                maxlength="100"
            />
            <!-- Keep these field names in sync with Laravel ProjectRequest. -->
            <FormKit
                type="text"
                name="project_url"
                label="Project link (optional)"
                placeholder="https://github.com/..."
                maxlength="255"
            />
            <FormKit
                type="text"
                name="technologies"
                label="Technologies (optional)"
                placeholder="Laravel, Vue, SQLite"
                maxlength="255"
            />
            <FormKit
                type="text"
                name="image_url"
                label="Image (optional)"
                placeholder="/images/washease.png or https://..."
                maxlength="255"
            />
        </FormKit>

        <button
            v-if="editingId !== null"
            type="button"
            class="mb-4 underline"
            :disabled="busy"
            @click="edit()"
        >
            Cancel edit
        </button>

        <ProjectList
            v-if="projects.length"
            :projects="projects"
            :busy="busy"
            @edit="edit"
            @remove="remove"
        />
        <p v-else>No projects have been added yet.</p>
    </section>
</template>
