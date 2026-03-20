<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import DeleteUserForm from './Partials/DeleteUserForm.vue';
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue';
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    mustVerifyEmail: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});
</script>

<template>
    <Head title="Настройки системы" />

    <MainLayout>
        <div class="py-12 px-4">
            <div class="max-w-4xl mx-auto space-y-12">
                
                <!-- Заголовок -->
                <div class="mb-10">
                    <h1 class="text-3xl md:text-5xl font-black text-white leading-tight uppercase tracking-tighter italic">
                        Конфигурация <span class="text-indigo-500">Узла</span>
                    </h1>
                    <p class="text-slate-500 font-bold mt-2 uppercase text-[10px] tracking-[0.3em]">Управление личными данными и безопасностью</p>
                </div>

                <!-- Блок: Личные данные -->
                <div class="bg-white/5 backdrop-blur-2xl p-6 md:p-10 shadow-2xl rounded-[3rem] border border-white/10">
                    <UpdateProfileInformationForm
                        :must-verify-email="mustVerifyEmail"
                        :status="status"
                    />
                </div>

                <!-- Блок: Безопасность (Пароль) -->
                <div class="bg-white/5 backdrop-blur-2xl p-6 md:p-10 shadow-2xl rounded-[3rem] border border-white/10">
                    <UpdatePasswordForm />
                </div>

                <!-- Блок: Опасная зона (Удаление) -->
                <div class="bg-red-500/5 backdrop-blur-2xl p-6 md:p-10 shadow-2xl rounded-[3rem] border border-red-500/10">
                    <DeleteUserForm />
                </div>
                
            </div>
        </div>
    </MainLayout>
</template>
