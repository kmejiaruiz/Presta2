<script setup lang="ts">
import Btn from '@/components/button/Btn.vue';
import InputForm from '@/components/form/InputForm.vue';
import LoanDetails from '@/components/LoanDetails.vue';
import LoanInformation from '@/components/LoanInformation.vue';
import LoanPayment from '@/components/LoanPayment.vue';
import LoanUser from '@/components/LoanUser.vue';
import Modal from '@/components/Modal.vue';
import ModelMedia from '@/components/ModelMedia.vue';
import useAuth from '@/composables/useAuth';
import AppLayout from '@/layouts/AppLayout.vue';
import toast from '@/utils/toast';
import { useForm } from '@inertiajs/vue3';
import { Form } from 'vee-validate';
import { ref } from 'vue';

interface Props {
    client: any;
    loan: any;
    payments: any;
    media: any;
    users: any;
}

const props = defineProps<Props>();

const openModal = ref(false);
const { can } = useAuth();

const form = useForm({
    action: '',
    user_action: '',
});

const routes = [
    { to: route('dashboard.clients.index'), name: 'Clientes' },
    { to: route('dashboard.clients.show', props.client.id), name: props.client.name },
    { name: `Préstamo ${props.loan.code}` },
];

function submit() {
    form.put(route('dashboard.clients.loans.update', [props.client.id, props.loan.id]), {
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

function openAuthModal(action: string) {
    form.action = action;
    openModal.value = true;
}
</script>

<template>
    <AppLayout title="Datos del préstamo" :routes="routes">
        <Modal :isOpen="openModal" title="Confirmar">
            <Form @submit="submit">
                <div class="flex flex-col gap-4 py-4">
                    <div>
                        Para confirmar esta acción escriba <span class="font-bold">{{ form.action }}</span>
                    </div>
                    <InputForm v-model="form.user_action" name="confirmacion" rules="required" />
                </div>

                <div class="modal-action">
                    <button id="reset-user-form" type="reset"></button>
                    <Btn text="Cancelar" is-secondary @click.prevent="resetValues" />
                    <Btn :loading="form.processing" type="submit" text="Guardar" :disabled="form.action !== form.user_action" />
                </div>
            </Form>
        </Modal>

        <div class="mb-6 grid grid-cols-1 gap-4 lg:grid-cols-2">
            <LoanDetails :loan="loan" />

            <div>
                <div v-if="!loan.authorized_by && can('AUTORIZAR PRESTAMO')" class="card bg-base-100 mb-4 w-full border border-gray-200">
                    <div class="card-body">
                        <div class="flex justify-between">
                            <h2 class="text-2xl font-bold">Aprobación pendiente!</h2>
                        </div>
                        <p class="text-gray-500">
                            Este préstamo aún no ha sido aprobado por un administrador. Una vez aprobado, podrás realizar pagos asociados.
                        </p>
                        <p class="text-gray-500">
                            Si decides eliminar este préstamo, se borrará de forma permanente junto con todos sus datos relacionados, incluyendo
                            archivos y registros de pago.
                        </p>
                        <div class="mt-6 flex items-center justify-end gap-4">
                            <Btn v-if="can('ELIMINAR PRESTAMO')" text="Eliminar" is-secondary @click.prevent="openAuthModal('ELIMINAR')" />
                            <Btn text="Aprobar" @click.prevent="openAuthModal('APROBAR')" />
                        </div>
                    </div>
                </div>

                <LoanInformation :loan="loan" />
            </div>
        </div>

        <LoanUser v-if="can('VER COBRADORES DE PRESTAMO')" :loan="loan" :users="users" />

        <LoanPayment v-if="can('VER PAGOS DE PRESTAMO')" :loan="loan" :payments="payments" />

        <ModelMedia v-if="can('VER ARCHIVOS DE PRESTAMOS')" modelType="Loan" :modelId="loan.id" :media="media" collection="garantias" />
    </AppLayout>
</template>
