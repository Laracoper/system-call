<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    username: '', // ДОБАВИЛИ
    email: '',
    password: '',
    password_confirmation: '',
    bio: '',      // ДОБАВИЛИ
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Register" />

        <form @submit.prevent="submit">
            <!-- Имя -->
            <div>
                <InputLabel for="name" value="Имя" />
                <TextInput id="name" type="text" class="mt-1 block w-full" v-model="form.name" required autofocus autocomplete="name" />
                <InputError class="mt-2" :message="form.errors.name" />
            </div>

            <!-- Username (Никнейм) -->
            <div class="mt-4">
                <InputLabel for="username" value="Никнейм (Username)" />
                <TextInput id="username" type="text" class="mt-1 block w-full" v-model="form.username" required />
                <InputError class="mt-2" :message="form.errors.username" />
            </div>

            <!-- Email -->
            <div class="mt-4">
                <InputLabel for="email" value="Email" />
                <TextInput id="email" type="email" class="mt-1 block w-full" v-model="form.email" required autocomplete="username" />
                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <!-- О себе (Bio) -->
            <div class="mt-4">
                <InputLabel for="bio" value="О себе" />
                <textarea 
                    id="bio" 
                    class="w-full bg-white/5 border-white/10 rounded-[2rem] focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-slate-200 leading-relaxed p-6 placeholder-slate-600 shadow-inner" 
                    v-model="form.bio"
                    rows="3"
                ></textarea>
                <InputError class="mt-2" :message="form.errors.bio" />
            </div>

            <!-- Password -->
            <div class="mt-4">
                <InputLabel for="password" value="Пароль" />
                <TextInput id="password" type="password" class="mt-1 block w-full" v-model="form.password" required autocomplete="new-password" />
                <InputError class="mt-2" :message="form.errors.password" />
            </div>

            <!-- Confirm Password -->
            <div class="mt-4">
                <InputLabel for="password_confirmation" value="Подтверждение пароля" />
                <TextInput id="password_confirmation" type="password" class="mt-1 block w-full" v-model="form.password_confirmation" required autocomplete="new-password" />
                <InputError class="mt-2" :message="form.errors.password_confirmation" />
            </div>

            <div class="mt-4 flex items-center justify-end">
                <Link :href="route('login')" class="rounded-md text-sm text-gray-600 underline hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    Уже зарегистрированы?
                </Link>

                <PrimaryButton class="ms-4" :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                    Регистрация
                </PrimaryButton>
            </div>
        </form>
    </GuestLayout>
</template>
