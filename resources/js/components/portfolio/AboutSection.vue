<script setup lang="ts">
import { profile } from '@/data/profile';
</script>

<template>
    <section
        id="about"
        class="scroll-mt-16 bg-muted/40 px-4 py-16 sm:px-6 sm:py-20"
    >
        <div class="mx-auto max-w-3xl space-y-6">
            <h2 class="text-center text-3xl font-bold tracking-tight">
                About Me
            </h2>
            <p class="leading-relaxed">{{ profile.about }}</p>

            <div class="grid gap-6 sm:grid-cols-2">
                <div>
                    <h3 class="mb-2 text-lg font-semibold">Hobbies</h3>
                    <p class="leading-relaxed text-muted-foreground">
                        {{ profile.hobbies }}
                    </p>
                </div>
                <div>
                    <h3 class="mb-2 text-lg font-semibold">My Goals</h3>
                    <p class="leading-relaxed text-muted-foreground">
                        {{ profile.goals }}
                    </p>
                </div>
            </div>
        </div>
    </section>
</template>
