import { ref } from 'vue';
import { requestFailure } from '@/services/http';
import { deleteProject, saveProject } from '@/services/projects';
import type { ProjectFields } from '@/services/projects';
import type { Project } from '@/types/project';

const blankFields = (): ProjectFields => ({
    title: '',
    description: '',
    category: '',
    project_url: '',
    technologies: '',
    image_url: '',
});

export function useProjectEditor(initialProjects: Project[]) {
    const projects = ref([...initialProjects]);
    const editingId = ref<number | null>(null);
    const formKey = ref(0);
    const fields = ref<ProjectFields>(blankFields());

    const errors = ref<Record<string, string[]>>({});
    const message = ref('');
    const busy = ref(false);

    function clearErrors() {
        errors.value = {};
        message.value = '';
    }

    function edit(project: Project | null = null) {
        editingId.value = project?.id ?? null;
        fields.value = project
            ? {
                  title: project.title,
                  description: project.description,
                  category: project.category,
                  project_url: project.project_url ?? '',
                  technologies: project.technologies ?? '',
                  image_url: project.image_url ?? '',
              }
            : blankFields();
        clearErrors();
        // Rebuild the form with the selected project's values.
        formKey.value += 1;
    }

    async function run(action: () => Promise<void>) {
        // Block another write while the current one is pending.
        if (busy.value) return;
        busy.value = true;
        clearErrors();
        try {
            await action();
        } catch (error) {
            const failure = requestFailure(error);
            errors.value = failure.fields;
            message.value = failure.message;
        } finally {
            busy.value = false;
        }
    }

    function save(values: ProjectFields) {
        return run(async () => {
            // Wait for Laravel to save before changing the visible list.
            const saved = await saveProject(values, editingId.value);
            projects.value = [
                saved,
                ...projects.value.filter((project) => project.id !== saved.id),
            ].sort(
                (a, b) =>
                    b.created_at.localeCompare(a.created_at) || b.id - a.id,
            );
            edit();
        });
    }

    function remove(project: Project) {
        return run(async () => {
            await deleteProject(project.id);
            projects.value = projects.value.filter(
                (item) => item.id !== project.id,
            );
            // Leave edit mode if the project being edited was deleted.
            if (editingId.value === project.id) edit();
        });
    }

    return {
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
    };
}
