<script setup lang="ts">
import Btn from '@/components/button/Btn.vue';
import InputForm from '@/components/form/InputForm.vue';
import SelectForm from '@/components/form/SelectForm.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import toast from '@/utils/toast';
import { Link, useForm } from '@inertiajs/vue3';
import { Form } from 'vee-validate';
import { watch } from 'vue';

interface Props {
    client: any;
}

const props = defineProps<Props>();

const routes = [
    { to: route('dashboard.clients.index'), name: 'Clientes' },
    { to: route('dashboard.clients.show', props.client.id), name: props.client.name },
    { name: 'Nuevo préstamo' },
];

const frequencies = ['UNICO PAGO', 'SEMANAL', 'QUINCENAL', 'LUNES A VIERNES'];

const form = useForm({
    amount: 0,
    interest_type: 'PORCENTUAL',
    interest_percentage: 0,
    interest_amount: 0,
    total_amount: 0,
    start_date: '',
    end_date: '',
    frequency: 'SEMANAL',
    payment_type: 'MONTO',
    payment_amount: 0,
    payment_quantity: 0,
    last_payment_amount: 0,
});

const submit = () => {
    form.post(route('dashboard.clients.loans.store', props.client.id), {
        onError: (response) => {
            toast.error(Object.values(response)[0]);
        },
        onSuccess: () => {
            toast.success('Préstamo creado exitosamente.');
        },
    });
};

watch(
    () => form,
    (value) => {
        if (!value.amount) return;

        if (value.interest_type === 'PORCENTUAL') {
            form.interest_amount = value.amount * (value.interest_percentage / 100);
        } else {
            form.interest_percentage = (value.interest_amount * 100) / value.amount;
        }

        form.total_amount = Number(value.amount) + Number(form.interest_amount);

        if (value.frequency === 'UNICO PAGO') {
            form.payment_amount = form.total_amount;
        }

        if (form.payment_type === 'CANTIDAD') {
            //Si establezco la cantidad de pagos, calculo el monto de cada pago
            const result_payment_amount = form.total_amount / form.payment_quantity;

            if (Number.isFinite(result_payment_amount)) {
                form.payment_amount = result_payment_amount;
                form.last_payment_amount = result_payment_amount;
            } else {
                form.payment_amount = 0;
                form.last_payment_amount = 0;
            }
        } else {
            //Si establezco el monto de cada pago, calculo la cantidad de pagos
            const result_payment_quantity = form.total_amount / form.payment_amount;

            if (Number.isFinite(result_payment_quantity)) {
                form.payment_quantity = Math.ceil(result_payment_quantity);
                form.last_payment_amount = form.total_amount - form.payment_amount * Math.floor(result_payment_quantity);
            } else {
                form.payment_quantity = 0;
                form.last_payment_amount = 0;
            }
        }
    },
    {
        deep: true,
    },
);
</script>

<template>
    <AppLayout title="Nuevo préstamo" :routes="routes">
        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
            <Form @submit="submit" class="flex flex-col rounded-lg bg-white p-6 shadow">
                <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                    <InputForm v-model="form.amount" name="monto" text="Monto" rules="required" type="number" />

                    <SelectForm text="Tipo de interés" name="tipo" v-model="form.interest_type" rules="required">
                        <option value="PORCENTUAL">Interés porcentual</option>
                        <option value="FIJO">Interés fijo</option>
                    </SelectForm>

                    <InputForm
                        v-model="form.interest_percentage"
                        name="porcentaje"
                        text="Interés (%)"
                        rules="required"
                        :disabled="form.interest_type !== 'PORCENTUAL'"
                        type="number"
                    />

                    <InputForm
                        v-model="form.interest_amount"
                        name="monto_fijo"
                        text="Interés (C$)"
                        rules="required"
                        :disabled="form.interest_type !== 'FIJO'"
                        type="number"
                    />

                    <SelectForm text="Cuotas" name="tipo_abono" v-model="form.payment_type" rules="required">
                        <option value="MONTO">Establecer monto</option>
                        <option value="CANTIDAD">Establecer cantidad</option>
                    </SelectForm>

                    <SelectForm text="Frecuencia de cobro" name="frecuencia" v-model="form.frequency" rules="required">
                        <option v-for="frequency in frequencies" :value="frequency" :key="frequency">{{ frequency }}</option>
                    </SelectForm>

                    <InputForm
                        v-model="form.payment_amount"
                        name="monto_pago"
                        text="Monto a pagar"
                        rules="required"
                        :disabled="form.payment_type === 'CANTIDAD' || form.frequency === 'UNICO PAGO'"
                        type="number"
                    />

                    <InputForm
                        v-model="form.payment_quantity"
                        name="cantidad_pagos"
                        text="Cantidad de cuotas"
                        rules="required"
                        :disabled="form.payment_type === 'MONTO' || form.frequency === 'UNICO PAGO'"
                        type="number"
                    />

                    <InputForm v-model="form.last_payment_amount" name="ultimo_pago" text="Último pago" rules="required" disabled />

                    <InputForm v-model="form.start_date" name="inicio" text="Fecha de inicio" rules="required" type="date" />

                    <InputForm v-model="form.total_amount" name="total" text="Total a cancelar" rules="required" disabled />
                </div>

                <div class="modal-action">
                    <Link :href="route('dashboard.clients.show', client.id)">
                        <Btn text="Cancelar" is-secondary />
                    </Link>
                    <Btn :loading="form.processing" type="submit" text="Guardar" />
                </div>
            </Form>
        </div>
    </AppLayout>
</template>
