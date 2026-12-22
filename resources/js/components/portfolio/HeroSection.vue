<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { profile } from '@/data/profile';
</script>

<template>
    <section id="home" class="scroll-mt-16 px-4 py-16 sm:px-6 sm:py-24">
        <div
            class="mx-auto flex max-w-4xl flex-col items-center gap-8 text-center md:flex-row md:text-left"
        >
            <img
                :src="profile.photo"
                :alt="`Photo of ${profile.name}`"
                class="size-40 shrink-0 rounded-full object-cover shadow-md sm:size-48"
            />
            <div class="space-y-4">
                <h1 class="text-3xl font-bold tracking-tight sm:text-5xl">
                    {{ profile.name }}
                </h1>
                <p class="text-lg font-semibold text-muted-foreground">
                    {{ profile.tagline }}
                </p>
                <p class="max-w-xl leading-relaxed">{{ profile.intro }}</p>
                <Button as-child size="lg">
                    <a href="#about">Learn more about me</a>
                </Button>
            </div>
        </div>
    </section>
</template>
