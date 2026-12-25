<script setup lang="ts">
import { skills } from '@/data/profile';
</script>

<template>
    <section id="skills" class="scroll-mt-16 px-4 py-16 sm:px-6 sm:py-20">
        <div class="mx-auto max-w-6xl">
            <h2 class="mb-10 text-center text-3xl font-bold tracking-tight">
                My Skills
            </h2>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div
                    v-for="skill in skills"
                    :key="skill.title"
                    class="rounded-xl border bg-card p-6 text-center shadow-xs"
                >
                    <h3 class="mb-2 text-lg font-semibold">
                        {{ skill.title }}
                    </h3>
                    <p class="text-sm leading-relaxed text-muted-foreground">
                        {{ skill.description }}
                    </p>
                </div>
            </div>
        </div>
    </section>
</template>
