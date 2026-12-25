<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import type { Project } from '@/types';

defineProps<{
    projects: Project[];
}>();

function techList(technologies: string | null): string[] {
    return (technologies ?? '')
        .split(',')
        .map((tech) => tech.trim())
        .filter((tech) => tech !== '');
}
</script>

<template>
    <section
        id="projects"
        class="scroll-mt-16 bg-muted/40 px-4 py-16 sm:px-6 sm:py-20"
    >
        <div class="mx-auto max-w-6xl">
            <h2 class="mb-10 text-center text-3xl font-bold tracking-tight">
                My Projects
            </h2>

            <p
                v-if="projects.length === 0"
                class="rounded-xl border border-dashed p-10 text-center text-muted-foreground"
            >
                No projects have been added yet. Please check back soon.
            </p>

            <div v-else class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                <article
                    v-for="project in projects"
                    :key="project.id"
                    class="flex flex-col overflow-hidden rounded-xl border bg-card shadow-xs"
                >
                    <img
                        v-if="project.image_url"
                        :src="project.image_url"
                        :alt="`${project.title} preview`"
                        loading="lazy"
                        class="aspect-video w-full object-cover"
                    />
                    <div
                        v-else
                        aria-hidden="true"
                        class="flex aspect-video w-full items-center justify-center bg-muted text-4xl font-bold text-muted-foreground"
                    >
                        {{ project.title.charAt(0).toUpperCase() }}
                    </div>

                    <div class="flex flex-1 flex-col gap-3 p-5">
                        <Badge variant="secondary">{{
                            project.category
                        }}</Badge>
                        <h3 class="text-xl font-semibold">
                            {{ project.title }}
                        </h3>
                        <p
                            class="flex-1 text-sm leading-relaxed text-muted-foreground"
                        >
                            {{ project.description }}
                        </p>

                        <ul
                            v-if="techList(project.technologies).length"
                            class="flex flex-wrap gap-1.5"
                            aria-label="Technologies"
                        >
                            <li
                                v-for="tech in techList(project.technologies)"
                                :key="tech"
                            >
                                <Badge variant="outline">{{ tech }}</Badge>
                            </li>
                        </ul>

                        <Button
                            v-if="project.project_url"
                            as-child
                            variant="outline"
                            class="mt-1 w-fit"
                        >
                            <a
                                :href="project.project_url"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                View Project
                            </a>
                        </Button>
                    </div>
                </article>
            </div>
        </div>
    </section>
</template>
