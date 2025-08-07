<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { CategoryScale, Chart as ChartJS, Legend, LinearScale, LineElement, PointElement, Title, Tooltip } from 'chart.js';
import { Line } from 'vue-chartjs';

const props = defineProps<{
    stats: any;
    clients: any;
    months: any;
}>();

ChartJS.register(CategoryScale, LinearScale, PointElement, LineElement, Title, Tooltip, Legend);

const data = {
    labels: props.months,
    datasets: [
        {
            label: 'Registro de clientes',
            backgroundColor: '#422ad5',
            data: props.clients,
        },
    ],
};

const options = {
    responsive: true,
    maintainAspectRatio: true,
    tension: 0.5,
    plugins: {
        tooltip: {
            enabled: true,
            intersect: false,
        },
    },
    scales: {
        x: {
            grid: {
                display: false,
            },
        },
        y: {
            grid: {
                display: true,
            },
            beginAtZero: true,
        },
    },
};

const style = {
    height: '400px',
    width: '100%',
};
</script>

<template>
    <AppLayout title="Dashboard">
        <div v-for="(stat, key) in stats" :key="key" class="mb-6">
            <h1 class="mb-2 font-bold">{{ stat.group }}</h1>
            <div class="grid grid-cols-1 gap-4 lg:grid-cols-4">
                <div v-for="(item, index) in stat.items" :key="index" class="stats bg-white shadow">
                    <div class="stat">
                        <div class="stat-title">
                            {{ item.title }}
                        </div>
                        <div class="stat-value">
                            {{ item.value }}
                        </div>
                        <div v-if="item.description" class="stat-desc">
                            {{ item.description }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="rounded-lg bg-white px-4 py-6 shadow">
            <Line :data="data" :options="options" :style="style" />
        </div>
    </AppLayout>
</template>
