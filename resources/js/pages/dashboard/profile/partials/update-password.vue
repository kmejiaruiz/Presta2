<script setup lang="ts">
import Btn from '@/components/button/Btn.vue';
import InputForm from '@/components/form/InputForm.vue';
import toast from '@/utils/toast';
import { useForm } from '@inertiajs/vue3';
import { Form } from 'vee-validate';

const form = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

function submit() {
    form.put(route('password.update'), {
        onSuccess: () => {
            toast.success('Actualizado');
            document.getElementById('resetPasswordForm')?.click();
        },
        onError: (response) => {
            toast.error(Object.values(response)[0]);
        },
    });
}
</script>

<template>
    <Form @submit="submit" class="flex flex-col rounded-lg bg-white p-6 shadow">
        <div class="flex flex-1 flex-col gap-4">
            <InputForm
                text="Contraseña actual"
                name="contraseña"
                v-model="form.current_password"
                placeholder="********"
                rules="required"
                type="password"
            />

            <InputForm
                text="Nueva contraseña"
                name="nueva"
                v-model="form.password"
                placeholder="********"
                rules="required|password"
                type="password"
            />

            <InputForm
                text="Confirmar nueva contraseña"
                name="confirmacion"
                v-model="form.password_confirmation"
                placeholder="********"
                rules="required|confirmed:@nueva"
                type="password"
            />
        </div>

        <div class="modal-action">
            <button id="resetPasswordForm" type="reset"></button>
            <Btn :loading="form.processing" type="submit" text="Actualizar" />
        </div>
    </Form>
</template>
