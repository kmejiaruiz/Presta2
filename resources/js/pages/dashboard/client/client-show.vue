<script setup lang="ts">
import Btn from '@/components/button/Btn.vue';
import ModelMedia from '@/components/ModelMedia.vue';
import TheTable from '@/components/TheTable.vue';
import useAuth from '@/composables/useAuth';
import AppLayout from '@/layouts/AppLayout.vue';
import { format } from '@formkit/tempo';
import { Link } from '@inertiajs/vue3';
import { IconCalendarTime, IconCircleCheck, IconEye, IconPhoneCall, IconX } from '@tabler/icons-vue';

interface Props {
    client: any;
    loans: any;
    media: any;
}

const props = defineProps<Props>();
const { can } = useAuth();

const routes = [
    { to: route('dashboard.clients.index'), name: 'Clientes' },
    {
        name: props.client.name,
    },
];
</script>

<template>
    <AppLayout title="Datos del cliente" :routes="routes">
        <div class="mb-6 grid grid-cols-1 gap-4 lg:grid-cols-2">
            <TheTable>
                <template #body>
                    <tr>
                        <td class="border-r border-gray-200 text-gray-400">Nombre</td>
                        <td>{{ client.name }}</td>
                    </tr>
                    <tr>
                        <td class="border-r border-gray-200 text-gray-400">Cédula</td>
                        <td>{{ client.identification_number }}</td>
                    </tr>
                    <tr>
                        <td class="border-r border-gray-200 text-gray-400">Celular</td>
                        <td>{{ client.phone }}</td>
                    </tr>
                    <tr>
                        <td class="border-r border-gray-200 text-gray-400">Dirección</td>
                        <td>{{ client.address }}</td>
                    </tr>
                    <tr>
                        <td class="border-r border-gray-200 text-gray-400">Referencia</td>
                        <td>{{ client.reference }}</td>
                    </tr>
                    <tr>
                        <td class="border-r border-gray-200 text-gray-400">Estado</td>
                        <td>{{ client.status }}</td>
                    </tr>
                    <tr>
                        <td class="border-r border-gray-200 text-gray-400">Creado por</td>
                        <td>{{ client.user.name }} ({{ client.user.username }})</td>
                    </tr>
                    <tr>
                        <td class="border-r border-gray-200 text-gray-400">Acciones</td>
                        <td>
                            <div v-if="client.phone" class="flex items-center gap-4">
                                <a :href="`https://wa.me/505${client.phone}`" target="_blank">
                                    <img src="/images/wp.svg" alt="" class="w-6" />
                                </a>
                                <a :href="`tel:${client.phone}`" target="_blank">
                                    <IconPhoneCall />
                                </a>
                            </div>
                        </td>
                    </tr>
                </template>
            </TheTable>
        </div>

        <div v-if="can('VER PRESTAMOS DE CLIENTE')" class="mb-6">
            <div class="mb-6 flex items-center justify-between gap-4">
                <h2 class="text-lg font-bold">Préstamos</h2>
                <Link v-if="can('CREAR PRESTAMO')" :href="route('dashboard.clients.loans.create', client.id)">
                    <Btn text="Nuevo" />
                </Link>
            </div>

            <div class="hidden md:block">
                <TheTable>
                    <template #header>
                        <th>Aprobado</th>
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
                            <td colspan="10" class="text-center text-gray-400">No hay datos que mostrar</td>
                        </tr>
                        <tr v-for="loan in loans.data" :key="loan.id">
                            <td>
                                <IconCircleCheck v-if="loan.authorized_by" class="text-green-600" />
                                <IconX v-else class="text-gray-300" />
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
                                <Link :href="route('dashboard.clients.loans.show', [client.id, loan.id])">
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
                            <Link :href="route('dashboard.clients.loans.show', [client.id, loan.id])">
                                <Btn text="Detalles" />
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <ModelMedia v-if="can('VER ARCHIVOS DE CLIENTES')" modelType="Client" :modelId="client.id" :media="media" collection="documents" />
    </AppLayout>
</template>
