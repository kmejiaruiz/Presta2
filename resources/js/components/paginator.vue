<template>
    <div class="my-6 flex w-full items-center justify-center">
        <div class="join">
            <button :disabled="!prev" type="button" class="join-item btn" @click.prevent="getThisPage(prev)">«</button>
            <button class="join-item btn">
                {{ current }}
            </button>
            <button :disabled="!next" class="join-item btn" @click.prevent="getThisPage(next)">»</button>
        </div>
    </div>
</template>

<script setup lang="ts">
import { router } from '@inertiajs/vue3';

defineProps<{ prev?: string; next?: string; current: number }>();

function getThisPage(url?: string) {
    if (!url) return;
    const params = route().params;

    if (params.page) delete params.page;

    router.get(url, params, {
        preserveState: true,
        preserveScroll: true,
    });
}
</script>
