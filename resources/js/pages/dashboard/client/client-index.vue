<script setup lang="ts">
import Btn from '@/components/button/Btn.vue';
import InputForm from '@/components/form/InputForm.vue';
import SelectForm from '@/components/form/SelectForm.vue';
import Paginator from '@/components/paginator.vue';
import TheTable from '@/components/TheTable.vue';
import useAuth from '@/composables/useAuth';
import AppLayout from '@/layouts/AppLayout.vue';
import { clean } from '@/utils/query-params';
import { Link, router } from '@inertiajs/vue3';
import { IconEdit, IconEye, IconIdBadge2, IconPhone } from '@tabler/icons-vue';
import { watchDebounced } from '@vueuse/core';
import { ref } from 'vue';

interface Props {
    clients: any;
    statuses: any;
}

const routes = [{ name: 'Clientes' }];
const { can } = useAuth();

defineProps<Props>();

const urlSearchParams = new URLSearchParams(window.location.search);

const queryParams = ref({
    status: urlSearchParams.get('status') || '',
    identification_number: urlSearchParams.get('identification_number') || '',
    phone: urlSearchParams.get('phone') || '',
    name: urlSearchParams.get('name') || '',
});

watchDebounced(
    () => queryParams.value,
    (newParams) => {
        router.get(
            route('dashboard.clients.index'),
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
    <AppLayout title="Clientes" :routes="routes">
        <template #action>
            <Link v-if="can('CREAR CLIENTE')" :href="route('dashboard.clients.create')">
                <Btn text="Nuevo" />
            </Link>
        </template>

        <div class="mb-6 grid grid-cols-1 gap-4 lg:grid-cols-4">
            <InputForm v-model="queryParams.name" name="name" text="Nombre" placeholder="ej. Kenet Picado" type="search" />

            <InputForm v-model="queryParams.phone" name="phone" text="Celular" type="number" placeholder="ej. 86006856" />

            <InputForm
                v-model="queryParams.identification_number"
                name="identification_number"
                text="Identificación"
                placeholder="ej. 281-123456-7890A"
                type="search"
            />

            <SelectForm text="Estado" name="status" v-model="queryParams.status">
                <option value="">Todos</option>
                <option v-for="(status, index) in statuses" :key="index" :value="status.value">
                    {{ status.label }}
                </option>
            </SelectForm>
        </div>

        <!-- Tabla en desktop -->
        <div class="hidden md:block">
            <TheTable>
                <template #header>
                    <th>Nombre</th>
                    <th>Celular</th>
                    <th>Indentificación</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </template>
                <template #body>
                    <tr v-if="clients.data.length === 0">
                        <td colspan="5" class="text-center text-gray-400">No hay datos que mostrar</td>
                    </tr>
                    <tr v-for="(item, index) in clients.data" :key="index" class="hover:bg-gray-50">
                        <td>{{ item.name }}</td>
                        <td>{{ item.phone }}</td>
                        <td>{{ item.identification_number }}</td>
                        <td>{{ item.status }}</td>
                        <td>
                            <div class="flex w-full items-center gap-4">
                                <Link :href="route('dashboard.clients.show', item.id)"><IconEye /></Link>
                                <Link v-if="can('EDITAR CLIENTE')" :href="route('dashboard.clients.edit', item.id)"><IconEdit /></Link>
                            </div>
                        </td>
                    </tr>
                </template>
            </TheTable>
        </div>

        <!-- Cards en mobile -->
        <div class="block md:hidden">
            <div v-if="!clients.data.length" class="text-center text-gray-400">No hay datos que mostrar</div>
            <div v-else class="flex flex-col gap-3">
                <div v-for="item in clients.data" :key="item.id" class="card bg-white shadow">
                    <div class="card-body p-4">
                        <div class="card-title w-full">
                            <div class="flex w-full items-center justify-between">
                                <span class="font-semibold">{{ item.name }}</span>
                                <span class="badge badge-ghost">
                                    {{ item.status }}
                                </span>
                            </div>
                        </div>

                        <div class="mb-6 flex flex-col gap-2 text-gray-400">
                            <div class="flex items-center gap-1">
                                <IconPhone size="15" />
                                <span>{{ item.phone }}</span>
                            </div>
                            <div class="flex items-center gap-1">
                                <IconIdBadge2 size="15" />
                                <span>{{ item.identification_number }}</span>
                            </div>
                        </div>

                        <div class="card-actions flex items-center justify-end gap-4">
                            <Link v-if="can('EDITAR CLIENTE')" :href="route('dashboard.clients.edit', item.id)">
                                <Btn text="Editar" is-secondary />
                            </Link>
                            <Link :href="route('dashboard.clients.show', item.id)">
                                <Btn text="Detalles" />
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <Paginator :current="clients.current_page" :prev="clients.prev_page_url" :next="clients.next_page_url" />
    </AppLayout>
</template>
