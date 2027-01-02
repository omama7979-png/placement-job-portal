<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import {
    Building2,
    BriefcaseBusiness,
    LayoutGrid,
    UserRound,
} from '@lucide/vue';

import AppLogo from '@/components/AppLogo.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';

import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';

import { dashboard } from '@/routes';
import type { NavItem } from '@/types';

const page = usePage();

const role = computed(() => {
    const user = page.props.auth?.user as
        | { role?: string }
        | undefined;

    return user?.role?.toLowerCase() ?? '';
});

const mainNavItems = computed<NavItem[]>(() => {
    const items: NavItem[] = [
        {
            title: 'Dashboard',
            href: dashboard(),
            icon: LayoutGrid,
        },
    ];

    if (role.value === 'candidate') {
        items.push(
            {
                title: 'Opportunities',
                href: '/opportunities',
                icon: BriefcaseBusiness,
            },
            {
                title: 'My Profile',
                href: '/candidate/profile',
                icon: UserRound,
            },
        );
    }

    if (role.value === 'employer') {
        items.push(
            {
                title: 'My Opportunities',
                href: '/employer/opportunities',
                icon: BriefcaseBusiness,
            },
            {
                title: 'Company Profile',
                href: '/employer/company',
                icon: Building2,
            },
        );
    }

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

        <SidebarFooter>
            <NavUser />
        </SidebarFooter>
    </Sidebar>

    <slot />
</template>