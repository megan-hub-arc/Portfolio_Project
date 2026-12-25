<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    FolderGit2,
    FolderKanban,
    Globe,
    Inbox,
    LayoutGrid,
} from '@lucide/vue';
import { computed } from 'vue';
import AppLogo from '@/components/AppLogo.vue';
import NavMain from '@/components/NavMain.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { dashboard } from '@/routes';
import type { NavItem } from '@/types';

const page = usePage();

const mainNavItems = computed<NavItem[]>(() => {
    const items: NavItem[] = [
        {
            title: 'Dashboard',
            href: dashboard(),
            icon: LayoutGrid,
        },
    ];

    // Only the portfolio owner sees project management and the inbox.
    if (page.props.auth.user.is_owner) {
        items.push(
            {
                title: 'Manage Projects',
                href: '/projects/manage',
                icon: FolderKanban,
            },
            {
                title: 'Inbox',
                href: '/messages',
                icon: Inbox,
                badge: Number(page.props.unreadMessages ?? 0),
            },
        );
    }

    // Everyone sees the public portfolio and the repository, in the same list.
    items.push(
        {
            title: 'Public Portfolio',
            href: '/',
            icon: Globe,
        },
        {
            title: 'Repository',
            href: 'https://github.com/megan-hub-arc/Portfolio_Project',
            icon: FolderGit2,
        },
    );

    return items;
});
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="dashboard()">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>
    </Sidebar>
    <slot />
</template>
