<script setup lang="ts">
import Btn from '@/components/button/Btn.vue';
import InputForm from '@/components/form/InputForm.vue';
import SelectForm from '@/components/form/SelectForm.vue';
import Paginator from '@/components/paginator.vue';
import TheTable from '@/components/TheTable.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { clean } from '@/utils/query-params';
import { format } from '@formkit/tempo';
import { Link, router } from '@inertiajs/vue3';
import { IconCalendarTime, IconCircleCheck, IconEye, IconX } from '@tabler/icons-vue';
import { watchDebounced } from '@vueuse/core';
import { ref } from 'vue';

interface Props {
    loans: any;
}

defineProps<Props>();

const routes = [{ to: route('dashboard.loans.index'), name: 'Préstamos' }];

const urlSearchParams = new URLSearchParams(window.location.search);

const queryParams = ref({
    status: urlSearchParams.get('status') || '',
    client: urlSearchParams.get('client') || '',
    condition: urlSearchParams.get('condition') || '',
});

watchDebounced(
    () => queryParams.value,
    (newParams) => {
        router.get(
            route('dashboard.loans.index'),
            {
                ...clean(newParams),
            },
            {
                preserveState: true,
                preserveScroll: true,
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
    <AppLayout title="Préstamos" :routes="routes">
        <div class="mb-6 grid grid-cols-1 gap-4 lg:grid-cols-4">
            <InputForm v-model="queryParams.client" name="client" text="Cliente" placeholder="ej. Kenet Picado" type="search" />

            <SelectForm text="Estado" name="status" v-model="queryParams.status">
                <option value="">Todos</option>
                <option value="NO_AUTORIZADO">NO AUTORIZADO</option>
                <option value="EN_CURSO">EN CURSO</option>
                <option value="COMPLETADO">COMPLETADO</option>
                <option value="EXPIRADO">EXPIRADO</option>
            </SelectForm>
        </div>

        <div class="hidden md:block">
            <TheTable>
                <template #header>
                    <th></th>
                    <th>Cliente</th>
                    <th>ID</th>
                    <th>Estado</th>
                    <th>Período</th>
                    <th>Monto</th>
                    <th>Interés</th>
                    <th>Total a pagar</th>
                    <th>Abono</th>
                    <th>Frecuencia</th>
                    <td>Acciones</td>
                </template>
                <template #body>
                    <tr v-if="!loans.data.length">
                        <td colspan="11" class="text-center text-gray-400">No hay datos que mostrar</td>
                    </tr>
                    <tr v-for="loan in loans.data" :key="loan.id">
                        <td>
                            <IconCircleCheck v-if="loan.authorized_by" class="text-green-600" />
                            <IconX v-else class="text-gray-300" />
                        </td>
                        <td>
                            {{ loan.client.name }}
                        </td>
                        <td>{{ loan.code }}</td>
                        <td nowrap>
                            <span class="badge badge-ghost">{{ loan.status }}</span>
                        </td>
                        <td>{{ format(loan.start_date, 'short') }} - {{ format(loan.end_date, 'short') }}</td>
                        <td>{{ loan.formatted.amount }}</td>
                        <td>{{ loan.formatted.interest_amount }} ({{ loan.interest_percentage }}%)</td>
                        <td>{{ loan.formatted.total_amount }}</td>
                        <td>{{ loan.formatted.payment_amount }}</td>
                        <td>{{ loan.frequency }}</td>
                        <td>
                            <Link :href="route('dashboard.clients.loans.show', [loan.client_id, loan.id])">
                                <IconEye />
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
                        <div class="flex w-full items-center justify-between">
                            <span class="font-semibold">#{{ loan.code }}</span>
                            <span class="font-semibold">{{ loan.formatted.total_amount }}</span>
                        </div>
                    </div>

                    <div class="mb-6 flex flex-col gap-2 text-gray-400">
                        <div class="flex items-center gap-1 text-xs text-gray-500">
                            <IconCalendarTime class="text-gray-300" size="14" />
                            <span>{{ format(loan.start_date, 'short') }} - {{ format(loan.end_date, 'short') }}</span>
                        </div>

                        <div class="mb-2">
                            {{ loan.description }}
                        </div>
                    </div>

                    <div class="card-actions flex items-center justify-between gap-4">
                        <span class="badge badge-ghost">
                            {{ loan.status }}
                        </span>
                        <Link :href="route('dashboard.clients.loans.show', [loan.client_id, loan.id])">
                            <Btn text="Detalles" />
                        </Link>
                    </div>
                </div>
            </div>
        </div>

        <Paginator :current="loans.current_page" :prev="loans.prev_page_url" :next="loans.next_page_url" />
    </AppLayout>
</template>
