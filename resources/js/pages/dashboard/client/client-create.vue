<script setup lang="ts">
import Btn from '@/components/button/Btn.vue';
import InputForm from '@/components/form/InputForm.vue';
import SelectForm from '@/components/form/SelectForm.vue';
import useAuth from '@/composables/useAuth';
import AppLayout from '@/layouts/AppLayout.vue';
import type { IClient } from '@/types';
import { createMaskaConfig } from '@/utils/maska';
import toast from '@/utils/toast';
import { Link, useForm } from '@inertiajs/vue3';
import { vMaska } from 'maska/vue';
import { Form } from 'vee-validate';

const props = defineProps<{ client?: IClient; statuses: any }>();

const { can, hasRole } = useAuth();

const form = useForm({
    id: props.client?.id || '',
    name: props.client?.name || '',
    phone: props.client?.phone || '',
    identification_number: props.client?.identification_number || '',
    address: props.client?.address || '',
    reference: props.client?.reference || '',
    status: props.client?.status || (hasRole('GESTOR_DE_COBRO') ? props.statuses[2].value : props.statuses[0].value),
});

const submit = () => {
    if (form.id) {
        form.put(route('dashboard.clients.update', form.id), {
            onSuccess: () => {
                toast.success('Cliente actualizado exitosamente.');
            },
            onError: (response) => {
                toast.error(Object.values(response)[0]);
            },
        });
    } else {
        form.post(route('dashboard.clients.store'), {
            onSuccess: () => {
                toast.success('Cliente creado exitosamente.');
            },
            onError: (response) => {
                toast.error(Object.values(response)[0]);
            },
        });
    }
};
</script>

<template>
    <AppLayout title="Crear Cliente">
        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
            <Form @submit="submit" class="flex flex-col rounded-lg bg-white p-6 shadow">
                <div class="flex flex-1 flex-col gap-4">
                    <InputForm v-model="form.name" name="name" text="Nombre" rules="required" placeholder="ej. Kenet Picado" />

                    <InputForm v-model="form.phone" name="phone" text="Celular" type="number" rules="numeric|digits:8" placeholder="ej. 86006856" />

                    <InputForm
                        v-model="form.identification_number"
                        name="identificacion"
                        text="Identificación"
                        rules="required|length:16"
                        v-maska="createMaskaConfig('###-######-####A')"
                        placeholder="ej. 281-123456-7890A"
                    />

                    <InputForm
                        v-model="form.address"
                        label="Dirección"
                        name="address"
                        rules="required"
                        text="Dirección"
                        placeholder="ej. Calle 123"
                    />

                    <InputForm v-model="form.reference" label="Referencia" name="reference" text="Referencia" placeholder="ej. Casa #2" />

                    <SelectForm text="Estado" name="status" v-model="form.status" rules="required" :disabled="!can('CAMBIAR ESTADO DE CLIENTE')">
                        <option v-for="(status, index) in statuses" :key="index" :value="status.value">
                            {{ status.label }}
                        </option>
                    </SelectForm>
                </div>

                <div class="modal-action">
                    <Link :href="route('dashboard.clients.index')">
                        <Btn text="Cancelar" is-secondary />
                    </Link>
                    <Btn :loading="form.processing" type="submit" text="Guardar" />
                </div>
            </Form>
        </div>
    </AppLayout>
</template>
