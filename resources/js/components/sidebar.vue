<template>
    <ul class="menu text-base-content min-h-full w-64 space-y-1 border-r border-gray-200 bg-white p-4">
        <li>
            <img src="/favicon.png" alt="" class="mx-auto my-4 h-[4rem] w-auto" />
        </li>

        <li v-for="(item, index) in items.filter((r: SidebarItem) => r.show)" :key="index">
            <Link
                v-if="item.route"
                :href="route(item.route)"
                :data="item.params"
                class="flex items-center gap-4"
                :class="{
                    'menu-active': route().current(item.route) || item.children?.includes(route().current() as string),
                }"
            >
                <component v-if="item.icon" :is="item.icon" size="25"></component>
                <span>{{ item.name }}</span>
            </Link>

            <span v-else class="menu-title mt-2"> {{ item.name }} {{ route().current() }} </span>
        </li>
    </ul>
</template>

<script setup lang="ts">
import useAuth from '@/composables/useAuth';
import type { SidebarItem } from '@/types';
import { Link } from '@inertiajs/vue3';
import {
    IconActivity,
    IconBuildingBank,
    IconCash,
    IconCashMoveBack,
    IconCirclesFilled,
    IconHome,
    IconLogs,
    IconUserCog,
    IconUserPin,
} from '@tabler/icons-vue';

const { can } = useAuth();

const items: SidebarItem[] = [
    {
        name: 'Inicio',
        route: 'dashboard.index',
        icon: IconHome,
        show: true,
    },
    {
        name: 'Usuarios',
        route: 'dashboard.users.index',
        icon: IconUserCog,
        show: can('VER USUARIOS'),
    },
    {
        name: 'Clientes',
        route: 'dashboard.clients.index',
        icon: IconUserPin,
        show: can('VER CLIENTES'),
    },
    {
        name: 'Préstamos',
        route: 'dashboard.loans.index',
        icon: IconBuildingBank,
        show: can('VER PRESTAMOS'),
    },
    {
        name: 'Abonos',
        route: 'dashboard.payments.index',
        icon: IconCash,
        show: can('VER ABONOS'),
    },
    {
        name: 'Arqueos',
        route: 'dashboard.cash-count.index',
        icon: IconCashMoveBack,
        show: can('VER ARQUEOS'),
    },
    {
        name: 'Roles',
        route: 'dashboard.roles.index',
        icon: IconCirclesFilled,
        show: can('VER ROLES'),
    },
    {
        name: 'Actividad',
        route: 'dashboard.activity.index',
        icon: IconActivity,
        show: can('VER ACTIVIDAD'),
    },
    {
        name: 'Logs',
        route: 'dashboard.logs.index',
        icon: IconLogs,
        show: can('VER LOGS'),
    },
];
</script>
