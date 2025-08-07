<script setup lang="ts">
import Btn from '@/components/button/Btn.vue';
import InputForm from '@/components/form/InputForm.vue';
import GuestLayout from '@/layouts/GuestLayout.vue';
import toast from '@/utils/toast';
import { Link, useForm } from '@inertiajs/vue3';
import { Form } from 'vee-validate';

const form = useForm({
    username: '',
    password: '',
});

const submit = () => {
    form.post(route('login'), {
        onError: (response) => {
            toast.error(response.message);
        },
    });
};
</script>

<template>
    <GuestLayout title="Iniciar sesión">
        <Form @submit="submit" class="mb-4 flex flex-col gap-4">
            <InputForm text="Usuario" name="usuario" v-model="form.username" autofocus placeholder="ej. carlosperez" rules="required|alpha_dash" />

            <InputForm text="Contraseña" name="contraseña" v-model="form.password" type="password" placeholder="********" rules="required" />

            <Btn :loading="form.processing" text="Entrar" class="my-4 w-full" type="submit" />
        </Form>

        <div class="flex items-center justify-center gap-2">
            <span class="text-gray-400"> ¿No tienes cuenta? </span>
            <Link :href="route('register.index')"> Regístrate </Link>
        </div>
    </GuestLayout>
</template>
