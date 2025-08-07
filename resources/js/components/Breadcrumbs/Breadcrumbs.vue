<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

defineProps<{
    routes: Array<{ name: string; to?: string }>;
}>();
</script>

<template>
    <nav class="mb-4 text-sm text-gray-500" aria-label="Breadcrumb">
        <ol class="inline-flex list-none p-0">
            <li v-for="(item, idx) in routes" :key="idx" class="flex items-center">
                <template v-if="item.to">
                    <Link :href="item.to" class="hover:underline">{{ item.name }}</Link>
                </template>
                <template v-else>
                    <span class="font-semibold text-gray-700">{{ item.name }}</span>
                </template>
                <span v-if="idx < routes.length - 1" class="mx-2">/</span>
            </li>
        </ol>
    </nav>
</template>
