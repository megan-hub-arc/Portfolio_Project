<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Globe } from '@lucide/vue';
import { computed, ref } from 'vue';
import { Button } from '@/components/ui/button';
import type { Project } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Dashboard', href: '/dashboard' }],
    },
});

const props = defineProps<{
    isOwner: boolean;
    projectCount: number | null;
    categoryCount: number | null;
    latestProject: Project | null;
    projects: Project[] | null;
}>();

// The preview panel starts with the latest project; clicking a row swaps it.
const selectedId = ref<number | null>(props.latestProject?.id ?? null);

const selected = computed<Project | null>(
    () =>
        props.projects?.find((project) => project.id === selectedId.value) ??
        props.latestProject,
);

const formatDate = (value: string): string =>
    new Date(value).toLocaleDateString('en-PH', {
        month: 'short',
        day: 'numeric',
        year: 'numeric',
    });
</script>

<template>
    <Head title="Dashboard" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <template v-if="isOwner">
            <div class="grid gap-4 sm:grid-cols-3">
                <div
                    class="rounded-xl border bg-card p-5 text-center shadow-xs"
                >
                    <p class="text-sm text-muted-foreground">Projects</p>
                    <p class="mt-1 text-3xl font-bold">{{ projectCount }}</p>
                </div>
                <div
                    class="rounded-xl border bg-card p-5 text-center shadow-xs"
                >
                    <p class="text-sm text-muted-foreground">Categories</p>
                    <p class="mt-1 text-3xl font-bold">{{ categoryCount }}</p>
                </div>
                <div
                    class="rounded-xl border bg-card p-5 text-center shadow-xs"
                >
                    <p class="text-sm text-muted-foreground">Latest project</p>
                    <p class="mt-1 truncate text-lg font-semibold">
                        {{ latestProject?.title ?? 'None yet' }}
                    </p>
                </div>
            </div>

            <div
                class="grid gap-4 lg:grid-cols-[minmax(0,1.6fr)_minmax(0,1fr)]"
            >
                <div
                    class="overflow-hidden rounded-xl border bg-card shadow-xs"
                >
                    <h2 class="border-b px-4 py-3 text-sm font-semibold">
                        All projects
                    </h2>
                    <p
                        v-if="!projects?.length"
                        class="p-4 text-sm text-muted-foreground"
                    >
                        No projects yet. Add one from Manage Projects.
                    </p>
                    <table v-else class="w-full text-sm">
                        <thead class="text-left text-muted-foreground">
                            <tr>
                                <th class="px-4 py-2 font-normal">Title</th>
                                <th class="px-2 py-2 font-normal">Category</th>
                                <th class="px-4 py-2 font-normal">Added</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="project in projects"
                                :key="project.id"
                                class="cursor-pointer border-t hover:bg-muted/50"
                                :class="{
                                    'bg-muted/60': project.id === selected?.id,
                                }"
                                @click="selectedId = project.id"
                            >
                                <td class="px-4 py-2.5">
                                    <button
                                        type="button"
                                        class="text-left font-medium"
                                        :aria-pressed="
                                            project.id === selected?.id
                                        "
                                        @click.stop="selectedId = project.id"
                                    >
                                        {{ project.title }}
                                    </button>
                                </td>
                                <td class="px-2 py-2.5">
                                    <span
                                        class="rounded-full bg-muted px-2 py-0.5 text-xs"
                                    >
                                        {{ project.category }}
                                    </span>
                                </td>
                                <td
                                    class="px-4 py-2.5 whitespace-nowrap text-muted-foreground"
                                >
                                    {{ formatDate(project.created_at) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <aside
                    v-if="selected"
                    class="overflow-hidden rounded-xl border bg-card shadow-xs"
                    aria-live="polite"
                >
                    <img
                        v-if="selected.image_url"
                        :src="selected.image_url"
                        :alt="selected.title"
                        class="h-40 w-full object-cover"
                    />
                    <div
                        v-else
                        class="flex h-40 items-center justify-center bg-muted text-sm text-muted-foreground"
                    >
                        No image
                    </div>
                    <div class="space-y-2 p-4">
                        <p class="text-xs text-muted-foreground">
                            {{
                                selected.id === latestProject?.id
                                    ? 'Latest project'
                                    : 'Project preview'
                            }}
                        </p>
                        <h2 class="text-lg font-semibold">
                            {{ selected.title }}
                        </h2>
                        <span class="rounded-full bg-muted px-2 py-0.5 text-xs">
                            {{ selected.category }}
                        </span>
                        <p class="text-sm text-muted-foreground">
                            {{ selected.description }}
                        </p>
                        <p v-if="selected.technologies" class="text-xs">
                            {{ selected.technologies }}
                        </p>
                        <a
                            v-if="selected.project_url"
                            :href="selected.project_url"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-block text-sm font-medium underline underline-offset-4"
                        >
                            View project
                        </a>
                    </div>
                </aside>
            </div>
        </template>

        <div v-else class="max-w-xl rounded-xl border bg-card p-6 shadow-xs">
            <h2 class="text-lg font-semibold">You are signed in</h2>
            <p class="mt-2 text-sm text-muted-foreground">
                Only the portfolio owner can manage projects. You can still
                update your own account settings or view the public portfolio.
            </p>
            <Button variant="outline" class="mt-4" as-child>
                <Link href="/">
                    <Globe />
                    View public portfolio
                </Link>
            </Button>
        </div>
    </div>
</template>
