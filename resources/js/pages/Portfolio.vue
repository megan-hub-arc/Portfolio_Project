<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AboutSection from '@/components/portfolio/AboutSection.vue';
import ContactSection from '@/components/portfolio/ContactSection.vue';
import ExperienceSection from '@/components/portfolio/ExperienceSection.vue';
import HeroSection from '@/components/portfolio/HeroSection.vue';
import PortfolioHeader from '@/components/portfolio/PortfolioHeader.vue';
import ProjectsSection from '@/components/portfolio/ProjectsSection.vue';
import SkillsSection from '@/components/portfolio/SkillsSection.vue';
import { profile } from '@/data/profile';
import type { Project } from '@/types';

defineProps<{
    projects: Project[];
}>();
</script>

<template>
    <Head :title="`${profile.name} | Portfolio`" />

    <div class="min-h-screen bg-background text-foreground">
        <PortfolioHeader />
        <main>
            <HeroSection />
            <AboutSection />
            <SkillsSection />
            <ProjectsSection :projects="projects" />
            <ExperienceSection />
            <ContactSection />
        </main>
        <footer
            class="border-t px-4 py-8 text-center text-sm text-muted-foreground"
        >
            <p>&copy; 2026 {{ profile.name }}. All rights reserved.</p>
            <p>Built with Laravel, Inertia and Vue.</p>
        </footer>
    </div>
</template>
