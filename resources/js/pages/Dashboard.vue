<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { FolderKanban, Globe } from '@lucide/vue';
import { Button } from '@/components/ui/button';
import type { Project } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Dashboard', href: '/dashboard' }],
    },
});

defineProps<{
    isOwner: boolean;
    projectCount: number | null;
    categoryCount: number | null;
    latestProject: Project | null;
}>();
</script>

<template>
    <Head title="Dashboard" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <template v-if="isOwner">
            <div class="grid gap-4 sm:grid-cols-3">
                <div class="rounded-xl border bg-card p-5 shadow-xs">
                    <p class="text-sm text-muted-foreground">Projects</p>
                    <p class="mt-1 text-3xl font-bold">{{ projectCount }}</p>
                </div>
                <div class="rounded-xl border bg-card p-5 shadow-xs">
                    <p class="text-sm text-muted-foreground">Categories</p>
                    <p class="mt-1 text-3xl font-bold">{{ categoryCount }}</p>
                </div>
                <div class="rounded-xl border bg-card p-5 shadow-xs">
                    <p class="text-sm text-muted-foreground">Latest project</p>
                    <p class="mt-1 truncate text-lg font-semibold">
                        {{ latestProject?.title ?? 'None yet' }}
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap gap-2">
                <Button as-child>
                    <Link href="/projects/manage">
                        <FolderKanban />
                        Manage Projects
                    </Link>
                </Button>
                <Button variant="outline" as-child>
                    <Link href="/">
                        <Globe />
                        View public portfolio
                    </Link>
                </Button>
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
