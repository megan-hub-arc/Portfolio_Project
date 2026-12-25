<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { Button } from '@/components/ui/button';
import { profile } from '@/data/profile';

const page = usePage();
const user = computed(() => page.props.auth.user);

const links = [
    { label: 'Home', href: '#home' },
    { label: 'About', href: '#about' },
    { label: 'Skills', href: '#skills' },
    { label: 'Projects', href: '#projects' },
    { label: 'Experience', href: '#experience' },
    { label: 'Contact', href: '#contact' },
];
</script>

<template>
    <header
        class="sticky top-0 z-40 border-b bg-background/90 backdrop-blur supports-[backdrop-filter]:bg-background/75"
    >
        <div
            class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-x-6 gap-y-1 px-4 py-2 sm:px-6"
        >
            <a href="#home" class="text-base font-semibold tracking-tight">
                {{ profile.name }}
            </a>

            <nav
                aria-label="Sections"
                class="order-3 -mx-1 flex w-full gap-1 overflow-x-auto pb-1 sm:order-none sm:mx-0 sm:w-auto sm:pb-0"
            >
                <a
                    v-for="link in links"
                    :key="link.href"
                    :href="link.href"
                    class="rounded-md px-3 py-1.5 text-sm text-muted-foreground transition-colors hover:bg-accent hover:text-accent-foreground"
                >
                    {{ link.label }}
                </a>
            </nav>

            <div class="flex items-center gap-2">
                <Button v-if="user" size="sm" as-child>
                    <Link href="/dashboard">Dashboard</Link>
                </Button>
                <Button v-else size="sm" variant="outline" as-child>
                    <Link href="/login">Owner log in</Link>
                </Button>
            </div>
        </div>
    </header>
</template>
