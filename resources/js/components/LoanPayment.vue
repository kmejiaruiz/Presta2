<script setup lang="ts">
import Modal from '@/components/Modal.vue';
import TheTable from '@/components/TheTable.vue';
import Btn from '@/components/button/Btn.vue';
import InputForm from '@/components/form/InputForm.vue';
import useAuth from '@/composables/useAuth';
import toast from '@/utils/toast';
import { format } from '@formkit/tempo';
import { useForm } from '@inertiajs/vue3';
import { useGeolocation } from '@vueuse/core';
import { Form } from 'vee-validate';
import { onMounted, ref } from 'vue';

interface Props {
    loan: any;
    payments: any;
}

const props = defineProps<Props>();
const openModal = ref(false);
const { can } = useAuth();
const { coords, resume } = useGeolocation();

const form = useForm({
    id: undefined,
    amount_paid: undefined,
    date_to_pay: undefined,
    metadata: {
        coords: {},
    },
});

function pay(payment: any) {
    form.id = payment.id;
    form.amount_paid = payment.amount_to_pay;
    form.date_to_pay = undefined;
    openModal.value = true;
}

function updateDateToPay(payment: any) {
    form.id = payment.id;
    form.amount_paid = undefined;
    form.date_to_pay = payment.date_to_pay;
    openModal.value = true;
}

function submit() {
    form.metadata.coords = coords.value;

    form.put(route('dashboard.loans.payments.update', [props.loan.id, form.id]), {
        preserveScroll: true,
        preserveState: true,
        onError: (response) => {
            toast.error(Object.values(response)[0]);
        },
        onSuccess: () => {
            toast.success('Guardado');
            resetValues();
        },
    });
}

function resetValues() {
    form.reset();
    openModal.value = false;
}

onMounted(() => {
    resume();
});
</script>

<template>
    <div class="mb-8">
        <Modal :isOpen="openModal" title="Abono">
            <Form @submit="submit">
                <div class="flex flex-col gap-4 py-4">
                    <InputForm
                        v-if="form.amount_paid !== undefined"
                        v-model="form.amount_paid"
                        name="monto"
                        text="Monto a pagar"
                        rules="required|min_value:1"
                        type="number"
                        placeholder="ej. 100"
                    />
                    <InputForm
                        v-if="form.date_to_pay !== undefined"
                        v-model="form.date_to_pay"
                        name="fecha"
                        text="Fecha de pago"
                        rules="required"
                        type="date"
                    />
                </div>

                <div class="modal-action">
                    <button id="reset-user-form" type="reset"></button>
                    <Btn text="Cancelar" is-secondary @click.prevent="resetValues" />
                    <Btn :loading="form.processing" type="submit" text="Guardar" />
                </div>
            </Form>
        </Modal>

        <div class="mb-6 flex items-center justify-between gap-4">
            <h2 class="text-lg font-bold">Pagos</h2>
        </div>

        <div class="hidden md:block">
            <TheTable>
                <template #header>
                    <th>#</th>
                    <th>Estado</th>
                    <th>Fecha</th>
                    <th>Abono a abonar</th>
                    <th>Monto abonado</th>
                    <th>Pagado el</th>
                    <th>Cobrador</th>
                    <th>Acciones</th>
                </template>
                <template #body>
                    <tr v-if="!payments.length">
                        <td colspan="8" class="text-center text-gray-400">No hay datos que mostrar</td>
                    </tr>
                    <tr v-for="(payment, index) in payments" :key="payment.id" :id="`payment-table-row-${payment.id}`">
                        <td>
                            {{ index + 1 }}
                        </td>
                        <td>
                            <span class="badge badge-ghost">
                                {{ payment.status }}
                            </span>
                        </td>
                        <td>
                            {{ format(payment.date_to_pay) }}
                        </td>
                        <td>
                            {{ payment.formatted.amount_to_pay }}
                        </td>
                        <td>
                            {{ payment.formatted.amount_paid }}
                        </td>
                        <td>
                            <span v-if="payment.paid_at">
                                {{ format(payment.paid_at, { date: 'long', time: 'short' }) }}
                            </span>
                        </td>
                        <td>
                            {{ payment.user?.name }}
                        </td>
                        <td>
                            <div v-if="loan.authorized_by" class="flex items-center gap-2">
                                <template v-if="!payment.amount_paid && !payment.paid_at">
                                    <Btn v-if="can('REAGENDAR ABONO')" text="Reagendar" is-secondary @click.prevent="updateDateToPay(payment)" />
                                    <Btn v-if="can('PAGAR ABONO')" text="Pagar" @click.prevent="pay(payment)" />
                                </template>

                                <template v-if="payment.amount_paid && payment.paid_at">
                                    <Btn
                                        v-if="can('EDITAR MONTO DE ABONO')"
                                        is-secondary
                                        text="Editar"
                                        @click.prevent="pay(payment)"
                                    />
                                    <Btn
                                        text="Descargar recibo"
                                    />
                                </template>
                            </div>
                        </td>
                    </tr>
                </template>
            </TheTable>
        </div>

        <div class="flex flex-col gap-4 md:hidden">
            <div v-if="!payments.length" class="text-center text-gray-400">No hay datos que mostrar</div>
            <div
                v-for="payment in payments"
                :key="payment.id"
                class="card shadow"
                :class="payment.status === 'COMPLETADO' ? 'bg-neutral text-white shadow-xl' : 'bg-white'"
                :id="`payment-card-row-${payment.id}`"
            >
                <div class="card-body p-4">
                    <div class="card-title mb-2 w-full">
                        <div class="flex w-full items-center justify-between">
                            <span class="font-semibold">{{ format(payment.date_to_pay) }}</span>
                            <span class="font-semibold">
                                {{ payment.amount_paid ? payment.formatted.amount_paid : payment.formatted.amount_to_pay }}
                            </span>
                        </div>
                    </div>

                    <div class="mb-2 flex flex-col gap-2">
                        <div v-if="payment.paid_at && payment.amount_paid">
                            Pagado el {{ format(payment.paid_at, { date: 'long', time: 'short' }) }} la cantidad de
                            {{ payment.formatted.amount_paid }}
                        </div>
                        <span v-if="payment.amount_paid && payment.amount_paid !== payment.amount_to_pay">
                            Se registró un pago distinto al abono esperado de
                            {{ payment.formatted.amount_to_pay }}.
                        </span>
                        <span v-if="payment.user"> Cobrador: {{ payment.user?.name }} </span>
                    </div>

                    <div v-if="loan.authorized_by" class="card-actions flex items-center justify-end gap-4">
                        <template v-if="!payment.amount_paid && !payment.paid_at">
                            <Btn v-if="can('REAGENDAR ABONO')" text="Reagendar" is-secondary @click.prevent="updateDateToPay(payment)" />
                            <Btn v-if="can('PAGAR ABONO')" text="Pagar" @click.prevent="pay(payment)" />
                        </template>

                        <template v-if="payment.amount_paid && payment.paid_at">
                            <Btn
                                v-if="can('EDITAR MONTO DE ABONO')"
                                is-secondary
                                text="Editar"
                                @click.prevent="pay(payment)"
                            />
                            <Btn
                                is-secondary
                                text="Descargar recibo"
                            />
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
