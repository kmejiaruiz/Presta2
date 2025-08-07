<script setup lang="ts">
import Btn from '@/components/button/Btn.vue';
import InputForm from '@/components/form/InputForm.vue';
import SelectForm from '@/components/form/SelectForm.vue';
import Paginator from '@/components/paginator.vue';
import TheTable from '@/components/TheTable.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { clean } from '@/utils/query-params';
import { Link, router } from '@inertiajs/vue3';
import { IconMap, IconPhone } from '@tabler/icons-vue';
import { watchDebounced } from '@vueuse/core';
import { ref } from 'vue';

interface Props {
    loans: any;
    frequencies: any;
}

defineProps<Props>();

const urlSearchParams = new URLSearchParams(window.location.search);

const queryParams = ref({
    frequency: urlSearchParams.get('frequency') || '',
    client: urlSearchParams.get('client') || '',
    date: urlSearchParams.get('date') || '',
});

watchDebounced(
    () => queryParams.value,
    (newParams) => {
        router.get(
            route('dashboard.payments.index'),
            {
                ...clean(newParams),
            },
            {
                preserveState: true,
                preserveScroll: true,
                only: ['loans'],
            },
        );
    },
    {
        debounce: 500,
        deep: true,
    },
);
</script>

<template>
    <AppLayout title="Abonos">
        <div class="mb-6 grid grid-cols-1 gap-4 lg:grid-cols-4">
            <InputForm v-model="queryParams.date" name="date" text="Fecha" type="date" />

            <InputForm v-model="queryParams.client" name="client" text="Cliente" placeholder="ej. Kenet Picado" type="search" />

            <SelectForm text="Frecuencia" name="frecuencia" v-model="queryParams.frequency">
                <option value="">Todos</option>
                <option v-for="frequency in frequencies" :key="frequency" :value="frequency">
                    {{ frequency }}
                </option>
            </SelectForm>
        </div>

        <div class="hidden md:block">
            <TheTable>
                <template #header>
                    <th>Abono ID</th>
                    <th>Cliente</th>
                    <th>Dirección</th>
                    <th>Teléfono</th>
                    <th>Monto a abonar</th>
                    <th>Frecuencia</th>
                    <td>Acciones</td>
                </template>
                <template #body>
                    <tr v-if="!loans.data.length">
                        <td colspan="7" class="text-center text-gray-400">No hay datos que mostrar</td>
                    </tr>
                    <tr v-for="loan in loans.data" :key="loan.id">
                        <td>
                            {{ loan.payments[0].code }}
                        </td>
                        <td>
                            {{ loan.client.name }}
                        </td>
                        <td>{{ loan.client.address }}</td>
                        <td>{{ loan.client.phone }}</td>
                        <td>{{ loan.payments[0].formatted.amount_to_pay }}</td>
                        <td>{{ loan.frequency }}</td>
                        <td>
                            <Link
                                :href="route('dashboard.clients.loans.show', [loan.client_id, loan.id]) + '#payment-table-row-' + loan.payments[0].id"
                            >
                                <Btn text="Detalles" />
                            </Link>
                        </td>
                    </tr>
                </template>
            </TheTable>
        </div>

        <div class="flex flex-col gap-4 md:hidden">
            <div v-if="!loans.data.length" class="text-center text-gray-400">No hay datos que mostrar</div>
            <div v-for="loan in loans.data" :key="loan.id" class="card bg-white shadow">
                <div class="card-body p-4">
                    <div class="card-title w-full">
                        <div class="flex w-full items-center justify-between gap-4">
                            <span class="font-semibold">
                                {{ loan.client.name }}
                            </span>
                            <span class="font-semibold">{{ loan.payments[0].formatted.amount_to_pay }}</span>
                        </div>
                    </div>

                    <div class="mb-6 flex flex-col gap-4 text-gray-400">
                        <div class="flex items-center gap-1 text-xs text-gray-500">
                            <IconPhone size="16" />
                            <span>{{ loan.client.phone }}</span>
                        </div>

                        <div class="flex items-center gap-1 text-xs text-gray-500">
                            <IconMap size="16" />
                            <span>
                                {{ loan.client.address }}
                                <span v-if="loan.client.reference">| {{ loan.client.reference }}</span>
                            </span>
                        </div>
                    </div>

                    <div class="card-actions flex items-center justify-between gap-4">
                        <span class="badge badge-ghost">
                            {{ loan.frequency }}
                        </span>
                        <Link :href="route('dashboard.clients.loans.show', [loan.client_id, loan.id]) + '#payment-card-row-' + loan.payments[0].id">
                            <Btn text="Detalles" />
                        </Link>
                    </div>
                </div>
            </div>
        </div>

        <Paginator :current="loans.current_page" :prev="loans.prev_page_url" :next="loans.next_page_url" />
    </AppLayout>
</template>
