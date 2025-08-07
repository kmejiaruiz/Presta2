<script setup lang="ts">
import Btn from '@/components/button/Btn.vue';
import InputForm from '@/components/form/InputForm.vue';
import { IUser } from '@/types';
import toast from '@/utils/toast';
import { format } from '@formkit/tempo';
import { useForm, usePage } from '@inertiajs/vue3';
import { Form } from 'vee-validate';

const { props } = usePage();
const user = props?.auth as IUser;

const form = useForm({
    id: user.id,
    name: user.name ?? '',
    username: user.username ?? '',
});

function submit() {
    form.put(route('dashboard.profile.update', form.id), {
        onSuccess: () => {
            toast.success('Actualizado');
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
            <InputForm text="Nombre completo" name="nombre" v-model="form.name" placeholder="ej. Juan Rulfo" rules="required" />

            <InputForm text="Usuario" name="usuario" v-model="form.username" placeholder="ej. carlosperez" rules="required|alpha_dash" />

            <div class="text-gray-400">{{ user.type }} | {{ user.status }}</div>

            <div class="text-gray-400">Registrado desde {{ format(user.created_at, 'full', 'es') }}</div>
        </div>

        <div class="modal-action">
            <Btn :loading="form.processing" type="submit" text="Actualizar" />
        </div>
    </Form>
</template>
