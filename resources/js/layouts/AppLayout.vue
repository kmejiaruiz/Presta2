<script setup lang="ts">
import Breadcrumbs from '@/components/Breadcrumbs/Breadcrumbs.vue';
import Sidebar from '@/components/sidebar.vue';
import type { IUser } from '@/types';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { IconLayoutSidebar } from '@tabler/icons-vue';

defineProps<{
    title: string;
    description?: string;
    routes?: any;
}>();

const { props } = usePage();
const user = props?.auth as IUser;
</script>

<template>
    <div id="modals"></div>

    <div class="drawer lg:drawer-open">
        <Head :title="title" />

        <input id="sidebar" type="checkbox" class="drawer-toggle" />

        <div class="drawer-content min-h-screen w-full bg-gray-50">
            <header class="mx-auto flex w-full items-center justify-between border-b border-gray-100 bg-white px-6 py-4">
                <section>
                    <label for="sidebar" class="drawer-button lg:hidden">
                        <IconLayoutSidebar size="25" />
                    </label>
                </section>

                <div class="dropdown dropdown-end">
                    <div tabindex="0" role="button" class="btn btn-ghost btn-circle avatar">
                        <div class="w-10 rounded-full">
                            <img alt="Profile" src="/profile.avif" />
                        </div>
                    </div>
                    <ul tabindex="0" class="menu menu-sm dropdown-content bg-base-100 rounded-box z-[1] mt-3 w-52 space-y-1 shadow">
                        <span class="menu-title">
                            {{ user.name }}
                        </span>
                        <li>
                            <Link :href="route('dashboard.profile.index')" class="p-2"> Perfil </Link>
                        </li>
                        <li>
                            <Link href="/logout" method="post" as="button" class="p-2">Salir</Link>
                        </li>
                    </ul>
                </div>
            </header>

            <main class="p-4">
                <div class="mb-6 flex items-center justify-between gap-4">
                    <div class="flex flex-col gap-1">
                        <Breadcrumbs v-if="routes" :routes="routes" />

                        <h2 v-if="title" class="text-lg font-bold">
                            {{ title }}
                        </h2>
                        <div v-if="description" class="text-sm text-balance text-gray-400">
                            {{ description }}
                        </div>
                    </div>

                    <slot name="action" />
                </div>

                <slot />
            </main>
        </div>

        <div class="drawer-side">
            <label for="sidebar" aria-label="close sidebar" class="drawer-overlay"></label>
            <Sidebar />
        </div>
    </div>
</template>
