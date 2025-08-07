<script setup lang="ts">
import Btn from '@/components/button/Btn.vue';
import InputForm from '@/components/form/InputForm.vue';
import GuestLayout from '@/layouts/GuestLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import { Form } from 'vee-validate';
import { watch } from 'vue';

const form = useForm({
    name: '',
    username: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register.store'));
};

watch(
    () => form.name,
    (value) => {
        form.username = value.toLowerCase().replace(/\s+/g, '');
    },
);
</script>

<template>
    <GuestLayout title="Registro">
        <Form @submit="submit" class="mb-4 flex flex-col gap-4">
            <InputForm text="Nombre completo" v-model="form.name" name="nombre" placeholder="ej. Jual Rulfo" rules="required" />

            <InputForm
                text="Nombre de usuario"
                v-model="form.username"
                name="usuario"
                placeholder="ej. juanrulfo"
                rules="required|alpha_dash|min:3|max:20"
            />

            <InputForm
                text="Contraseña"
                v-model="form.password"
                type="password"
                name="contraseña"
                placeholder="Escribe tu contraseña"
                rules="required|password"
            />

            <InputForm
                text="Confirmar contraseña"
                v-model="form.password_confirmation"
                type="password"
                name="confirmar"
                placeholder="Confirma tu contraseña"
                rules="required|confirmed:@contraseña"
            />

            <div class="text-sm text-gray-400">
                Una vez que realices tu registro solicita al administrador activar tu cuenta para poder iniciar sesión.
            </div>

            <Btn :loading="form.processing" text="Crear cuenta" class="w-full" type="submit" />
        </Form>

        <div class="text-center text-gray-400">
            ¿Ya tienes cuenta?
            <Link :href="route('login')" class="text-neutral"> Iniciar sesión </Link>
        </div>
    </GuestLayout>
</template>
