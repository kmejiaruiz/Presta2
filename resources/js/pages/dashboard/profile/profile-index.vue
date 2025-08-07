<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import UpdateInformation from '@/pages/dashboard/profile/partials/update-information.vue';
import UpdatePassword from '@/pages/dashboard/profile/partials/update-password.vue';
</script>

<template>
    <AppLayout title="Perfil">
        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
            <UpdateInformation />

            <UpdatePassword />
        </div>
    </AppLayout>
</template>
